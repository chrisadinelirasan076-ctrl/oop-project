<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\MaintenanceTask;
use App\Models\RepairRecord;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->canManageFacilities()) {
            return $this->adminDashboard();
        }

        if ($user->isMaintenance()) {
            return $this->maintenanceDashboard($user);
        }

        return $this->reporterDashboard($user);
    }

    private function adminDashboard(): View
    {
        $totalReports = DamageReport::count();
        $pendingReports = DamageReport::where('status', DamageReport::STATUS_PENDING)->count();
        $criticalHighReports = DamageReport::whereIn('priority', [DamageReport::PRIORITY_HIGH, DamageReport::PRIORITY_CRITICAL])
            ->whereNotIn('status', [DamageReport::STATUS_COMPLETED, DamageReport::STATUS_REJECTED, DamageReport::STATUS_CANCELLED])
            ->count();
        $ongoingRepairs = MaintenanceTask::whereIn('status', [MaintenanceTask::STATUS_ASSIGNED, MaintenanceTask::STATUS_IN_PROGRESS, MaintenanceTask::STATUS_ON_HOLD])->count();
        $completedRepairs = MaintenanceTask::whereIn('status', [MaintenanceTask::STATUS_COMPLETED, MaintenanceTask::STATUS_VERIFIED])->count();
        $totalExpenses = (float) RepairRecord::sum('total_cost');

        // Classrooms with recurring damage (count >= 2 reports)
        $recurringClassrooms = Classroom::with('building')
            ->has('damageReports', '>=', 2)
            ->withCount('damageReports')
            ->orderByDesc('damage_reports_count')
            ->limit(5)
            ->get();

        $recentReports = DamageReport::with(['user', 'classroom.building', 'category'])
            ->latest()
            ->limit(7)
            ->get();

        $recentTasks = MaintenanceTask::with(['damageReport.classroom.building', 'assignedTechnician'])
            ->latest()
            ->limit(5)
            ->get();

        // Chart data: by category
        $categoryCounts = FacilityCategory::withCount('damageReports')
            ->orderByDesc('damage_reports_count')
            ->limit(6)
            ->get()
            ->map(fn ($cat) => ['name' => $cat->name, 'count' => $cat->damage_reports_count]);

        // Chart data: by priority
        $priorityCounts = [
            'Low' => DamageReport::where('priority', 'low')->count(),
            'Medium' => DamageReport::where('priority', 'medium')->count(),
            'High' => DamageReport::where('priority', 'high')->count(),
            'Critical' => DamageReport::where('priority', 'critical')->count(),
        ];

        // System Admin specific telemetry
        $totalUsers = User::count();
        $userCountsByRole = [
            'system_admin' => User::where('role', User::ROLE_SYSTEM_ADMIN)->count(),
            'school_admin' => User::where('role', User::ROLE_SCHOOL_ADMIN)->count(),
            'maintenance' => User::where('role', User::ROLE_MAINTENANCE)->count(),
            'student_teacher' => User::where('role', User::ROLE_STUDENT_TEACHER)->count(),
        ];
        $totalBuildings = Building::count();
        $totalClassrooms = Classroom::count();
        $totalFacilities = Facility::count();
        $recentLogs = \App\Models\ActivityLog::with('user')->latest()->limit(5)->get();

        return view('dashboards.admin', compact(
            'totalReports',
            'pendingReports',
            'criticalHighReports',
            'ongoingRepairs',
            'completedRepairs',
            'totalExpenses',
            'recurringClassrooms',
            'recentReports',
            'recentTasks',
            'categoryCounts',
            'priorityCounts',
            'totalUsers',
            'userCountsByRole',
            'totalBuildings',
            'totalClassrooms',
            'totalFacilities',
            'recentLogs'
        ));
    }

    private function maintenanceDashboard(User $user): View
    {
        $myTasksQuery = MaintenanceTask::where('assigned_to', $user->id);

        $totalAssigned = (clone $myTasksQuery)->count();
        $assignedTasks = (clone $myTasksQuery)->where('status', MaintenanceTask::STATUS_ASSIGNED)->count();
        $inProgress = (clone $myTasksQuery)->where('status', MaintenanceTask::STATUS_IN_PROGRESS)->count();
        $onHold = (clone $myTasksQuery)->where('status', MaintenanceTask::STATUS_ON_HOLD)->count();
        $completed = (clone $myTasksQuery)->whereIn('status', [MaintenanceTask::STATUS_COMPLETED, MaintenanceTask::STATUS_VERIFIED])->count();

        $tasks = (clone $myTasksQuery)
            ->with(['damageReport.classroom.building', 'damageReport.category', 'damageReport.facility'])
            ->latest()
            ->limit(10)
            ->get();

        $urgentTasks = (clone $myTasksQuery)
            ->whereIn('status', [MaintenanceTask::STATUS_ASSIGNED, MaintenanceTask::STATUS_IN_PROGRESS])
            ->whereHas('damageReport', fn ($q) => $q->whereIn('priority', ['high', 'critical']))
            ->with(['damageReport.classroom.building'])
            ->get();

        return view('dashboards.maintenance', compact(
            'totalAssigned',
            'assignedTasks',
            'inProgress',
            'onHold',
            'completed',
            'tasks',
            'urgentTasks'
        ));
    }

    private function reporterDashboard(User $user): View
    {
        $myReportsQuery = DamageReport::where('user_id', $user->id);

        $totalSubmitted = (clone $myReportsQuery)->count();
        $pendingCount = (clone $myReportsQuery)->where('status', DamageReport::STATUS_PENDING)->count();
        $inProgressCount = (clone $myReportsQuery)->whereIn('status', [DamageReport::STATUS_ASSIGNED, DamageReport::STATUS_IN_PROGRESS, DamageReport::STATUS_APPROVED])->count();
        $completedCount = (clone $myReportsQuery)->where('status', DamageReport::STATUS_COMPLETED)->count();

        $recentReports = (clone $myReportsQuery)
            ->with(['classroom.building', 'category', 'facility', 'maintenanceTask.assignedTechnician'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboards.reporter', compact(
            'totalSubmitted',
            'pendingCount',
            'inProgressCount',
            'completedCount',
            'recentReports'
        ));
    }
}
