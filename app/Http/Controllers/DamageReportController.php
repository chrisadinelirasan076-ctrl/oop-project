<?php

namespace App\Http\Controllers;

use App\Domain\Priority\PriorityEvaluator;
use App\Http\Requests\DamageReportStoreRequest;
use App\Models\ActivityLog;
use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\MaintenanceTask;
use App\Models\StatusHistory;
use App\Models\SystemNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DamageReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = DamageReport::with(['user', 'classroom.building', 'category', 'facility', 'maintenanceTask.assignedTechnician']);

        // Non-staff only see their own reports
        if ($user->isStudentTeacher()) {
            $query->where('user_id', $user->id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%{$search}%")
                    ->orWhere('damage_type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('classroom', fn ($c) => $c->where('room_number', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Priority filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('facility_category_id', $request->input('category_id'));
        }

        // Building filter
        if ($request->filled('building_id')) {
            $query->whereHas('classroom', fn ($c) => $c->where('building_id', $request->input('building_id')));
        }

        $reports = $query->latest()->paginate(15)->withQueryString();

        $buildings = Building::where('is_active', true)->orderBy('name')->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();

        return view('reports.index', compact('reports', 'buildings', 'categories'));
    }

    public function create(): View
    {
        $buildings = Building::where('is_active', true)->with(['classrooms' => fn ($q) => $q->where('status', 'available')])->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();

        return view('reports.create', compact('buildings', 'categories'));
    }

    public function store(DamageReportStoreRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validated();

        // Handle photo upload securely
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        // Evaluate priority and safety hazards using domain encapsulation
        $isSafetyHazard = $request->boolean('is_safety_hazard');
        $priorityInput = $request->input('priority', 'medium');
        $evaluator = new PriorityEvaluator($priorityInput, $isSafetyHazard);
        $finalPriority = $evaluator->getPriority();

        // Generate clean report number: REP-YYYYMM-XXXX
        $countThisMonth = DamageReport::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count() + 1;
        $reportNumber = sprintf('REP-%s-%04d', now()->format('Ym'), $countThisMonth);

        // Check for potential duplicate reports in this classroom/facility within last 14 days
        $potentialDuplicate = DamageReport::where('classroom_id', $validated['classroom_id'])
            ->where('facility_category_id', $validated['facility_category_id'])
            ->where('created_at', '>=', now()->subDays(14))
            ->whereNotIn('status', [DamageReport::STATUS_COMPLETED, DamageReport::STATUS_REJECTED])
            ->first();

        $report = DamageReport::create([
            'report_number' => $reportNumber,
            'user_id' => $user->id,
            'classroom_id' => $validated['classroom_id'],
            'facility_id' => $validated['facility_id'] ?? null,
            'facility_category_id' => $validated['facility_category_id'],
            'damage_type' => $validated['damage_type'],
            'location_details' => $validated['location_details'] ?? null,
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'priority' => $finalPriority,
            'status' => DamageReport::STATUS_PENDING,
            'is_safety_hazard' => $isSafetyHazard,
        ]);

        // Record status history
        StatusHistory::create([
            'trackable_type' => DamageReport::class,
            'trackable_id' => $report->id,
            'previous_status' => null,
            'new_status' => DamageReport::STATUS_PENDING,
            'changed_by' => $user->id,
            'remarks' => 'Initial damage report submission.',
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'REPORT_CREATED',
            'subject_type' => DamageReport::class,
            'subject_id' => $report->id,
            'description' => "Damage report {$reportNumber} submitted by {$user->name} (".($isSafetyHazard ? 'SAFETY HAZARD' : $finalPriority).").",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Notify school administrators
        $admins = User::whereIn('role', [User::ROLE_SCHOOL_ADMIN, User::ROLE_SYSTEM_ADMIN])->get();
        foreach ($admins as $admin) {
            SystemNotification::create([
                'user_id' => $admin->id,
                'title' => $isSafetyHazard ? '🚨 CRITICAL SAFETY HAZARD REPORTED' : 'New Damage Report Submitted',
                'message' => "Report {$reportNumber} ({$report->damage_type}) at {$report->classroom->full_location}.",
                'type' => $isSafetyHazard ? 'danger' : 'info',
                'link' => route('reports.show', $report->id),
                'is_read' => false,
            ]);
        }

        $successMessage = "Damage report {$reportNumber} has been successfully submitted!";
        if ($potentialDuplicate) {
            $successMessage .= " Note: Another active report (#{$potentialDuplicate->report_number}) exists for this room/category and has been flagged for admin review.";
        }

        return redirect()->route('reports.show', $report->id)->with('success', $successMessage);
    }

    public function show(DamageReport $report): View
    {
        $this->authorize('view', $report);

        $report->load([
            'user',
            'classroom.building',
            'category',
            'facility',
            'reviewer',
            'maintenanceTask.assignedTechnician',
            'maintenanceTask.repairRecord.materials',
            'statusHistories.user',
        ]);

        // Look for duplicate/similar reports in the same classroom
        $duplicateReports = DamageReport::where('classroom_id', $report->classroom_id)
            ->where('id', '!=', $report->id)
            ->where(function ($q) use ($report) {
                $q->where('facility_category_id', $report->facility_category_id)
                    ->orWhere('facility_id', $report->facility_id);
            })
            ->latest()
            ->limit(5)
            ->get();

        // Check recurring damage count for facility or classroom
        $recurringCount = DamageReport::where('classroom_id', $report->classroom_id)
            ->where('facility_category_id', $report->facility_category_id)
            ->count();

        $technicians = User::where('role', User::ROLE_MAINTENANCE)->where('is_active', true)->orderBy('name')->get();

        return view('reports.show', compact('report', 'duplicateReports', 'recurringCount', 'technicians'));
    }

    public function edit(DamageReport $report): View
    {
        $this->authorize('update', $report);

        $buildings = Building::where('is_active', true)->with('classrooms')->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();
        $facilities = Facility::where('classroom_id', $report->classroom_id)->get();

        return view('reports.edit', compact('report', 'buildings', 'categories', 'facilities'));
    }

    public function update(Request $request, DamageReport $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'facility_category_id' => ['required', 'exists:facility_categories,id'],
            'damage_type' => ['required', 'string', 'max:100'],
            'location_details' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'priority' => ['nullable', 'in:low,medium,high,critical'],
            'is_safety_hazard' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('photo')) {
            if ($report->photo_path) {
                Storage::disk('public')->delete($report->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('reports', 'public');
        }

        $data['is_safety_hazard'] = $request->boolean('is_safety_hazard');

        // Admins can adjust priority directly; reporters use evaluator
        if (Auth::user()->canManageFacilities() && !empty($data['priority'])) {
            // Keep admin set priority
        } else {
            $evaluator = new PriorityEvaluator($data['priority'] ?? $report->priority, $data['is_safety_hazard']);
            $data['priority'] = $evaluator->getPriority();
        }

        $report->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'REPORT_UPDATED',
            'subject_type' => DamageReport::class,
            'subject_id' => $report->id,
            'description' => "Damage report {$report->report_number} was updated.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('reports.show', $report->id)->with('success', 'Damage report updated successfully.');
    }

    public function destroy(DamageReport $report): RedirectResponse
    {
        $this->authorize('delete', $report);

        $reportNumber = $report->report_number;

        if ($report->photo_path) {
            Storage::disk('public')->delete($report->photo_path);
        }

        $report->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'REPORT_DELETED',
            'description' => "Damage report {$reportNumber} deleted.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('reports.index')->with('success', "Report {$reportNumber} has been deleted.");
    }

    /**
     * Review report priority and approval/rejection.
     */
    public function review(Request $request, DamageReport $report): RedirectResponse
    {
        $this->authorize('review', $report);

        $request->validate([
            'priority' => ['required', 'in:low,medium,high,critical'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
            'decision' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:decision,reject', 'nullable', 'string', 'max:500'],
        ]);

        $decision = $request->input('decision');
        $oldStatus = $report->status;

        if ($decision === 'reject') {
            $report->update([
                'priority' => $request->input('priority'),
                'admin_notes' => $request->input('admin_notes'),
                'rejection_reason' => $request->input('rejection_reason'),
                'status' => DamageReport::STATUS_REJECTED,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            StatusHistory::create([
                'trackable_type' => DamageReport::class,
                'trackable_id' => $report->id,
                'previous_status' => $oldStatus,
                'new_status' => DamageReport::STATUS_REJECTED,
                'changed_by' => Auth::id(),
                'remarks' => "Rejected: {$request->input('rejection_reason')}",
            ]);

            if ($report->user) {
                SystemNotification::create([
                    'user_id' => $report->user->id,
                    'title' => 'Damage Report Rejected',
                    'message' => "Your report #{$report->report_number} was rejected. Reason: {$request->input('rejection_reason')}",
                    'type' => 'danger',
                    'link' => route('reports.show', $report->id),
                    'is_read' => false,
                ]);
            }

            return back()->with('success', "Report #{$report->report_number} was marked as rejected.");
        }

        // Approved
        $report->update([
            'priority' => $request->input('priority'),
            'admin_notes' => $request->input('admin_notes'),
            'status' => DamageReport::STATUS_APPROVED,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        StatusHistory::create([
            'trackable_type' => DamageReport::class,
            'trackable_id' => $report->id,
            'previous_status' => $oldStatus,
            'new_status' => DamageReport::STATUS_APPROVED,
            'changed_by' => Auth::id(),
            'remarks' => "Approved by administrator. Priority set to {$request->input('priority')}.",
        ]);

        return back()->with('success', "Report #{$report->report_number} approved and ready for technician assignment.");
    }
}
