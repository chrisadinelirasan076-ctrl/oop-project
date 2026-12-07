<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        $buildings = Building::withCount(['classrooms', 'facilities'])->latest()->paginate(15);
        return view('admin.buildings.index', compact('buildings'));
    }

    public function create(): View
    {
        return view('admin.buildings.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:30', 'unique:buildings,code'],
            'description' => ['nullable', 'string', 'max:500'],
            'number_of_floors' => ['required', 'integer', 'min:1', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $building = Building::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'BUILDING_CREATED',
            'subject_type' => Building::class,
            'subject_id' => $building->id,
            'description' => "Building {$building->name} ({$building->code}) registered.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.buildings.index')->with('success', "Building '{$building->name}' created successfully.");
    }

    public function edit(Building $building): View
    {
        return view('admin.buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:30', 'unique:buildings,code,'.$building->id],
            'description' => ['nullable', 'string', 'max:500'],
            'number_of_floors' => ['required', 'integer', 'min:1', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $building->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'BUILDING_UPDATED',
            'subject_type' => Building::class,
            'subject_id' => $building->id,
            'description' => "Building {$building->name} updated.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.buildings.index')->with('success', "Building '{$building->name}' updated successfully.");
    }

    public function destroy(Building $building): RedirectResponse
    {
        if ($building->classrooms()->count() > 0) {
            return back()->with('error', "Cannot delete building '{$building->name}' because it contains registered classrooms.");
        }

        $name = $building->name;
        $building->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'BUILDING_DELETED',
            'description' => "Building {$name} deleted.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('admin.buildings.index')->with('success', "Building '{$name}' deleted successfully.");
    }
}
