<?php

namespace App\Http\Controllers;

use App\Domain\Maintenance\Actions\AssignMaintenanceAction;
use App\Domain\Maintenance\Actions\CompleteRepairAction;
use App\Domain\Maintenance\Actions\UpdateRepairStatusAction;
use App\Http\Requests\AssignTechnicianRequest;
use App\Http\Requests\CompleteRepairRequest;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use App\Models\User;
use App\Services\MaintenanceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MaintenanceTaskController extends Controller
{
    protected MaintenanceService $maintenanceService;

    public function __construct(MaintenanceService $maintenanceService)
    {
        $this->maintenanceService = $maintenanceService;
    }

    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = MaintenanceTask::with([
            'damageReport.classroom.building',
            'damageReport.category',
            'damageReport.facility',
            'assignedTechnician',
            'assignedAdmin',
            'repairRecord',
        ]);

        if ($user->isMaintenance()) {
            $query->where('assigned_to', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('technician_id') && $user->canManageFacilities()) {
            $query->where('assigned_to', $request->input('technician_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('damageReport', function ($q) use ($search) {
                $q->where('report_number', 'like', "%{$search}%")
                    ->orWhere('damage_type', 'like', "%{$search}%")
                    ->orWhereHas('classroom', fn ($c) => $c->where('room_number', 'like', "%{$search}%"));
            });
        }

        $tasks = $query->latest()->paginate(15)->withQueryString();
        $technicians = User::where('role', User::ROLE_MAINTENANCE)->where('is_active', true)->orderBy('name')->get();

        return view('maintenance.index', compact('tasks', 'technicians'));
    }

    public function show(MaintenanceTask $task): View
    {
        $this->authorize('view', $task);

        $task->load([
            'damageReport.classroom.building',
            'damageReport.category',
            'damageReport.facility',
            'damageReport.user',
            'assignedTechnician',
            'assignedAdmin',
            'repairRecord.materials',
            'statusHistories.user',
        ]);

        return view('maintenance.show', compact('task'));
    }

    /**
     * POLYMORPHISM IN ACTION:
     * Assigns a technician by instantiating AssignMaintenanceAction
     * and passing it to MaintenanceService::executeAction().
     */
    public function assign(AssignTechnicianRequest $request, DamageReport $report): RedirectResponse
    {
        $this->authorize('assign', $report);

        $validated = $request->validated();

        // Update priority if admin changed it
        $report->update(['priority' => $validated['priority']]);

        // Find or create the MaintenanceTask container
        $task = MaintenanceTask::firstOrCreate(
            ['damage_report_id' => $report->id],
            [
                'assigned_to' => $validated['assigned_to'],
                'assigned_by' => Auth::id(),
                'assigned_at' => Carbon::now(),
                'expected_completion_date' => $validated['expected_completion_date'],
                'instructions' => $validated['instructions'] ?? null,
                'status' => MaintenanceTask::STATUS_ASSIGNED,
            ]
        );

        // Instantiating the concrete action (Child of AbstractMaintenanceAction)
        $action = new AssignMaintenanceAction($task, Auth::user(), $validated);

        // Polymorphic invocation through the MaintenanceService!
        $result = $this->maintenanceService->executeAction($action);

        if (!$result->isSuccess()) {
            return back()->with('error', $result->getMessage());
        }

        return redirect()->route('reports.show', $report->id)->with('success', $result->getMessage());
    }

    /**
     * POLYMORPHISM IN ACTION:
     * Technician updates status (In Progress, On Hold) via UpdateRepairStatusAction.
     */
    public function updateStatus(Request $request, MaintenanceTask $task): RedirectResponse
    {
        $this->authorize('updateStatus', $task);

        if ($request->input('status') === 'completed') {
            return redirect()->route('maintenance.tasks.complete_form', $task->id)->with('info', 'Please record materials used, repair costs, and before/after photos to finalize and complete this repair task.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:assigned,in_progress,on_hold'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'hold_reason' => ['nullable', 'required_if:status,on_hold', 'string', 'max:500'],
        ]);

        // Instantiating the concrete action
        $action = new UpdateRepairStatusAction($task, Auth::user(), $data);

        // Polymorphic invocation
        $result = $this->maintenanceService->executeAction($action);

        if (!$result->isSuccess()) {
            return back()->with('error', $result->getMessage());
        }

        return back()->with('success', $result->getMessage());
    }

    public function completeForm(MaintenanceTask $task): View|RedirectResponse
    {
        $this->authorize('complete', $task);

        $task->load(['damageReport.classroom.building', 'damageReport.category', 'damageReport.facility', 'repairRecord.materials']);

        return view('maintenance.complete', compact('task'));
    }

    /**
     * POLYMORPHISM & ENCAPSULATION IN ACTION:
     * Submits completed repair work via CompleteRepairAction,
     * which uses the encapsulated RepairCost domain class.
     */
    public function completeSubmit(CompleteRepairRequest $request, MaintenanceTask $task): RedirectResponse
    {
        $this->authorize('complete', $task);

        $validated = $request->validated();

        // Handle uploaded before/after photos
        $beforePhotoPath = $task->repairRecord ? $task->repairRecord->before_photo_path : null;
        if ($request->hasFile('before_photo')) {
            $beforePhotoPath = $request->file('before_photo')->store('repairs', 'public');
        }

        $afterPhotoPath = $task->repairRecord ? $task->repairRecord->after_photo_path : null;
        if ($request->hasFile('after_photo')) {
            $afterPhotoPath = $request->file('after_photo')->store('repairs', 'public');
        }

        $validated['before_photo_path'] = $beforePhotoPath;
        $validated['after_photo_path'] = $afterPhotoPath;

        // Instantiate CompleteRepairAction
        $action = new CompleteRepairAction($task, Auth::user(), $validated);

        // Execute polymorphically via service
        $result = $this->maintenanceService->executeAction($action);

        if (!$result->isSuccess()) {
            return back()->withInput()->with('error', $result->getMessage());
        }

        return redirect()->route('maintenance.tasks.show', $task->id)->with('success', $result->getMessage());
    }
}
