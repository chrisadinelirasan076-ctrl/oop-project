<?php

namespace App\Http\Controllers;

use App\Domain\Maintenance\Actions\VerifyRepairAction;
use App\Http\Requests\VerifyRepairRequest;
use App\Models\MaintenanceTask;
use App\Models\RepairRecord;
use App\Services\MaintenanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminRepairController extends Controller
{
    protected MaintenanceService $maintenanceService;

    public function __construct(MaintenanceService $maintenanceService)
    {
        $this->maintenanceService = $maintenanceService;
    }

    public function index(Request $request): View
    {
        $query = RepairRecord::with([
            'maintenanceTask.damageReport.classroom.building',
            'maintenanceTask.damageReport.category',
            'technician',
            'verifier',
            'materials',
        ]);

        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->input('verification_status'));
        }

        $records = $query->latest()->paginate(15)->withQueryString();

        $totalExpenses = RepairRecord::sum('total_cost');
        $pendingVerifications = RepairRecord::where('verification_status', RepairRecord::VERIFICATION_PENDING)->count();

        return view('admin.repairs.index', compact('records', 'totalExpenses', 'pendingVerifications'));
    }

    public function show(MaintenanceTask $task): View
    {
        $task->load([
            'damageReport.classroom.building',
            'damageReport.category',
            'damageReport.facility',
            'assignedTechnician',
            'repairRecord.materials',
            'repairRecord.verifier',
            'statusHistories.user',
        ]);

        return view('admin.repairs.show', compact('task'));
    }

    /**
     * POLYMORPHISM IN ACTION:
     * Admin verifies repair work via VerifyRepairAction.
     */
    public function verify(VerifyRepairRequest $request, MaintenanceTask $task): RedirectResponse
    {
        $this->authorize('verify', $task);

        $validated = $request->validated();

        $action = new VerifyRepairAction($task, Auth::user(), $validated);
        $result = $this->maintenanceService->executeAction($action);

        if (!$result->isSuccess()) {
            return back()->with('error', $result->getMessage());
        }

        return redirect()->route('admin.repairs.index')->with('success', $result->getMessage());
    }
}
