<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\RepairRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecurringDamageController extends Controller
{
    public function index(Request $request): View
    {
        // 1. Facilities with recurring damage (count >= 2 reports)
        $facilityQuery = Facility::with(['classroom.building', 'category'])
            ->has('damageReports', '>=', 2)
            ->withCount('damageReports')
            ->orderByDesc('damage_reports_count');

        if ($request->filled('category_id')) {
            $facilityQuery->where('facility_category_id', $request->input('category_id'));
        }

        $recurringFacilities = $facilityQuery->paginate(10, ['*'], 'facilities_page');

        // Calculate repair vs replace metrics for each recurring facility
        foreach ($recurringFacilities as $facility) {
            $totalRepairsSpent = (float) RepairRecord::whereHas('maintenanceTask.damageReport', function ($q) use ($facility) {
                $q->where('facility_id', $facility->id);
            })->sum('total_cost');

            $facility->total_spent = $totalRepairsSpent;
            $replacementCost = (float) $facility->estimated_cost;
            $facility->replacement_cost = $replacementCost > 0 ? $replacementCost : 2500.00;

            // Decision Engine: Repair or Replace
            $costRatio = $facility->replacement_cost > 0 ? ($totalRepairsSpent / $facility->replacement_cost) : 1.0;
            if ($facility->damage_reports_count >= 4 || $costRatio >= 0.70) {
                $facility->recommendation = 'RECOMMEND REPLACEMENT';
                $facility->recommendation_badge = 'danger';
                $facility->recommendation_reason = 'Cumulative repair expense (₱'.number_format($totalRepairsSpent, 2).') has exceeded 70% of replacement value, or frequent recurring breakdown ('.$facility->damage_reports_count.' times).';
            } elseif ($costRatio >= 0.40 || $facility->damage_reports_count >= 2) {
                $facility->recommendation = 'UNDER EVALUATION';
                $facility->recommendation_badge = 'warning text-dark';
                $facility->recommendation_reason = 'Repeat issues detected. Monitor subsequent maintenance expenses.';
            } else {
                $facility->recommendation = 'VIABLE TO REPAIR';
                $facility->recommendation_badge = 'success';
                $facility->recommendation_reason = 'Cost of repair remains economically sound compared to new equipment purchase.';
            }
        }

        // 2. Classrooms with recurring damage issues (count >= 2)
        $recurringClassrooms = Classroom::with('building')
            ->has('damageReports', '>=', 2)
            ->withCount('damageReports')
            ->orderByDesc('damage_reports_count')
            ->get();

        return view('admin.recurring.index', compact('recurringFacilities', 'recurringClassrooms'));
    }

    public function facilityHistory(Facility $facility): View
    {
        $facility->load(['classroom.building', 'category']);

        $reports = DamageReport::where('facility_id', $facility->id)
            ->with(['user', 'maintenanceTask.repairRecord.materials', 'maintenanceTask.assignedTechnician'])
            ->latest()
            ->get();

        $totalSpent = (float) RepairRecord::whereHas('maintenanceTask.damageReport', function ($q) use ($facility) {
            $q->where('facility_id', $facility->id);
        })->sum('total_cost');

        return view('admin.recurring.facility_history', compact('facility', 'reports', 'totalSpent'));
    }

    public function classroomHistory(Classroom $classroom): View
    {
        $classroom->load('building');

        $reports = DamageReport::where('classroom_id', $classroom->id)
            ->with(['user', 'category', 'facility', 'maintenanceTask.repairRecord'])
            ->latest()
            ->get();

        $totalSpent = (float) RepairRecord::whereHas('maintenanceTask.damageReport', function ($q) use ($classroom) {
            $q->where('classroom_id', $classroom->id);
        })->sum('total_cost');

        return view('admin.recurring.classroom_history', compact('classroom', 'reports', 'totalSpent'));
    }
}
