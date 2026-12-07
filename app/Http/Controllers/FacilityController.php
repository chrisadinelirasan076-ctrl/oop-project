<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Building;
use App\Models\Classroom;
use App\Models\Facility;
use App\Models\FacilityCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Facility::with(['classroom.building', 'category'])->withCount('damageReports');

        if ($request->filled('building_id')) {
            $query->whereHas('classroom', fn ($c) => $c->where('building_id', $request->input('building_id')));
        }

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->input('classroom_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('facility_category_id', $request->input('category_id'));
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->input('condition'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('facility_code', 'like', "%{$search}%")
                    ->orWhere('brand_model', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        $facilities = $query->latest()->paginate(15)->withQueryString();

        $buildings = Building::where('is_active', true)->orderBy('name')->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();

        return view('admin.facilities.index', compact('facilities', 'buildings', 'categories'));
    }

    public function create(): View
    {
        $buildings = Building::where('is_active', true)->with('classrooms')->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();

        return view('admin.facilities.create', compact('buildings', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'facility_category_id' => ['required', 'exists:facility_categories,id'],
            'facility_code' => ['required', 'string', 'max:50', 'unique:facilities,facility_code'],
            'name' => ['required', 'string', 'max:120'],
            'brand_model' => ['nullable', 'string', 'max:120'],
            'serial_number' => ['nullable', 'string', 'max:80'],
            'condition' => ['required', 'in:good,fair,damaged,under_maintenance,decommissioned'],
            'purchase_date' => ['nullable', 'date'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $facility = Facility::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'FACILITY_REGISTERED',
            'subject_type' => Facility::class,
            'subject_id' => $facility->id,
            'description' => "Facility {$facility->name} ({$facility->facility_code}) registered.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.facilities.index')->with('success', "Facility {$facility->name} registered successfully.");
    }

    public function edit(Facility $facility): View
    {
        $buildings = Building::where('is_active', true)->with('classrooms')->get();
        $categories = FacilityCategory::where('is_active', true)->orderBy('name')->get();

        return view('admin.facilities.edit', compact('facility', 'buildings', 'categories'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $request->validate([
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'facility_category_id' => ['required', 'exists:facility_categories,id'],
            'facility_code' => ['required', 'string', 'max:50', 'unique:facilities,facility_code,'.$facility->id],
            'name' => ['required', 'string', 'max:120'],
            'brand_model' => ['nullable', 'string', 'max:120'],
            'serial_number' => ['nullable', 'string', 'max:80'],
            'condition' => ['required', 'in:good,fair,damaged,under_maintenance,decommissioned'],
            'purchase_date' => ['nullable', 'date'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $facility->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'FACILITY_UPDATED',
            'subject_type' => Facility::class,
            'subject_id' => $facility->id,
            'description' => "Facility {$facility->name} ({$facility->facility_code}) updated.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.facilities.index')->with('success', "Facility {$facility->name} updated successfully.");
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->damageReports()->count() > 0) {
            return back()->with('error', "Cannot delete facility '{$facility->name}' because it has historical damage reports. You may change its condition to Decommissioned instead.");
        }

        $name = $facility->name;
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', "Facility {$name} deleted successfully.");
    }
}
