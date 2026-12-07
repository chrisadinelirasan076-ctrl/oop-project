<?php

namespace App\Http\Controllers;

use App\Domain\Reporting\Exporters\CsvReportExporter;
use App\Domain\Reporting\Exporters\PrintHtmlReportExporter;
use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\FacilityCategory;
use App\Models\User;
use App\Services\ReportExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportExportController extends Controller
{
    protected ReportExportService $exportService;

    public function __construct(ReportExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    public function index(Request $request): View|Response
    {
        $query = DamageReport::with([
            'user',
            'classroom.building',
            'category',
            'facility',
            'maintenanceTask.assignedTechnician',
            'maintenanceTask.repairRecord',
        ]);

        // Date range filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Building filter
        if ($request->filled('building_id')) {
            $query->whereHas('classroom', fn ($c) => $c->where('building_id', $request->input('building_id')));
        }

        // Classroom filter
        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->input('classroom_id'));
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('facility_category_id', $request->input('category_id'));
        }

        // Priority filter
        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Technician filter
        if ($request->filled('technician_id')) {
            $query->whereHas('maintenanceTask', fn ($m) => $m->where('assigned_to', $request->input('technician_id')));
        }

        // Handle Export Request
        if ($request->has('export') && in_array($request->input('export'), ['csv', 'print'], true)) {
            $reports = $query->latest()->get();

            $headers = [
                'Report Number',
                'Report Date',
                'Reporter',
                'Building',
                'Classroom',
                'Category',
                'Facility',
                'Damage Type',
                'Priority',
                'Status',
                'Safety Hazard',
                'Assigned Technician',
                'Repair Cost (₱)',
            ];

            $rows = $reports->map(function ($r) {
                $repairCost = $r->maintenanceTask && $r->maintenanceTask->repairRecord
                    ? number_format($r->maintenanceTask->repairRecord->total_cost, 2)
                    : '0.00';

                return [
                    'report_number' => $r->report_number,
                    'date' => $r->created_at->format('Y-m-d H:i'),
                    'reporter' => $r->user ? $r->user->name : 'N/A',
                    'building' => $r->classroom && $r->classroom->building ? $r->classroom->building->name : 'N/A',
                    'classroom' => $r->classroom ? $r->classroom->room_number : 'N/A',
                    'category' => $r->category ? $r->category->name : 'N/A',
                    'facility' => $r->facility ? $r->facility->name : 'General',
                    'damage_type' => $r->damage_type,
                    'priority' => ucfirst($r->priority),
                    'status' => ucfirst(str_replace('_', ' ', $r->status)),
                    'safety_hazard' => $r->is_safety_hazard ? 'YES' : 'NO',
                    'technician' => $r->maintenanceTask && $r->maintenanceTask->assignedTechnician ? $r->maintenanceTask->assignedTechnician->name : 'Unassigned',
                    'cost' => $repairCost,
                ];
            })->toArray();

            // POLYMORPHIC EXPORT EXECUTION:
            $exporter = $request->input('export') === 'csv'
                ? new CsvReportExporter()
                : new PrintHtmlReportExporter();

            return $this->exportService->exportReport($exporter, $headers, $rows, 'facility_maintenance_report');
        }

        $reports = $query->latest()->paginate(20)->withQueryString();

        $buildings = Building::where('is_active', true)->orderBy('name')->get();
        $classrooms = Classroom::orderBy('room_number')->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();
        $technicians = User::where('role', User::ROLE_MAINTENANCE)->where('is_active', true)->orderBy('name')->get();

        return view('admin.reports.index', compact('reports', 'buildings', 'classrooms', 'categories', 'technicians'));
    }
}
