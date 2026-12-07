<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Building;
use App\Models\Classroom;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        $query = Classroom::with('building')->withCount(['facilities', 'damageReports']);

        if ($request->filled('building_id')) {
            $query->where('building_id', $request->input('building_id'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $classrooms = $query->paginate(15)->withQueryString();
        $buildings = Building::where('is_active', true)->orderBy('name')->get();

        return view('admin.classrooms.index', compact('classrooms', 'buildings'));
    }

    public function create(): View
    {
        $buildings = Building::where('is_active', true)->orderBy('name')->get();
        return view('admin.classrooms.create', compact('buildings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_number' => [
                'required',
                'string',
                'max:40',
                Rule::unique('classrooms')->where(fn ($q) => $q->where('building_id', $request->input('building_id'))),
            ],
            'name' => ['nullable', 'string', 'max:120'],
            'floor_level' => ['required', 'integer', 'min:1', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['required', 'in:available,under_maintenance,inactive'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $classroom = Classroom::create($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CLASSROOM_CREATED',
            'subject_type' => Classroom::class,
            'subject_id' => $classroom->id,
            'description' => "Classroom {$classroom->room_number} added to {$classroom->building->name}.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.classrooms.index')->with('success', "Classroom {$classroom->room_number} added successfully.");
    }

    public function edit(Classroom $classroom): View
    {
        $buildings = Building::where('is_active', true)->orderBy('name')->get();
        return view('admin.classrooms.edit', compact('classroom', 'buildings'));
    }

    public function update(Request $request, Classroom $classroom): RedirectResponse
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'room_number' => [
                'required',
                'string',
                'max:40',
                Rule::unique('classrooms')->where(fn ($q) => $q->where('building_id', $request->input('building_id')))->ignore($classroom->id),
            ],
            'name' => ['nullable', 'string', 'max:120'],
            'floor_level' => ['required', 'integer', 'min:1', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['required', 'in:available,under_maintenance,inactive'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $classroom->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CLASSROOM_UPDATED',
            'subject_type' => Classroom::class,
            'subject_id' => $classroom->id,
            'description' => "Classroom {$classroom->room_number} updated.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.classrooms.index')->with('success', "Classroom {$classroom->room_number} updated successfully.");
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        if ($classroom->facilities()->count() > 0) {
            return back()->with('error', "Cannot delete classroom {$classroom->room_number} because it has registered equipment/facilities.");
        }

        $room = $classroom->room_number;
        $classroom->delete();

        return redirect()->route('admin.classrooms.index')->with('success', "Classroom {$room} deleted successfully.");
    }

    /**
     * API for dynamic dropdowns in damage reporting form.
     */
    public function getFacilities(Classroom $classroom): JsonResponse
    {
        $facilities = $classroom->facilities()->with('category')->get();
        return response()->json($facilities);
    }
}
