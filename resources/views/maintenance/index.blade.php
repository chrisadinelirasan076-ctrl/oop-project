@extends('layouts.app')

@section('title', 'Maintenance Tasks')
@section('page_title', auth()->user()->isMaintenance() ? 'My Maintenance Tasks' : 'All Maintenance Tasks')
@section('page_subtitle', 'Monitor assigned technician repair schedules, update task statuses, and verify repair completions.')

@section('content')
<!-- Filter Bar -->
<div class="card mb-4 border-0 shadow-sm">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('maintenance.tasks.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search ref, room, keyword...">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <select class="form-select form-select-sm" name="status">
                    <option value="">All Task Statuses</option>
                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned (New)</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed (Pending Verify)</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified & Closed</option>
                </select>
            </div>

            @if(auth()->user()->canManageFacilities())
                <div class="col-6 col-md-3">
                    <select class="form-select form-select-sm" name="technician_id">
                        <option value="">All Technicians</option>
                        @foreach($technicians as $t)
                            <option value="{{ $t->id }}" {{ request('technician_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-12 col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i> Filter</button>
                @if(request()->anyFilled(['search', 'status', 'technician_id']))
                    <a href="{{ route('maintenance.tasks.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Task Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Task #</th>
                        <th>Classroom & Location</th>
                        <th>Damage Issue</th>
                        <th>Priority</th>
                        <th>Assigned Tech</th>
                        <th>Target Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $t)
                        <tr>
                            <td class="fw-bold">
                                #{{ $t->id }}
                                <div class="text-muted small" style="font-size: 0.72rem;">{{ $t->damageReport->report_number }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $t->damageReport->classroom->full_location }}</div>
                                <div class="text-muted small">{{ $t->damageReport->category->name }}</div>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $t->damageReport->damage_type }}</div>
                                @if($t->damageReport->is_safety_hazard)
                                    <span class="badge bg-danger py-0" style="font-size: 0.65rem;">HAZARD</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-priority-{{ $t->damageReport->priority }} px-2 py-1">
                                    {{ ucfirst($t->damageReport->priority) }}
                                </span>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $t->assignedTechnician->name ?? 'Unassigned' }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">{{ $t->assignedTechnician->phone ?? '' }}</div>
                            </td>
                            <td class="small">
                                {{ $t->expected_completion_date ? $t->expected_completion_date->format('M d, Y') : 'N/A' }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $t->getStatusBadgeClass() }} px-2 py-1">
                                    {{ ucfirst(str_replace('_', ' ', $t->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('maintenance.tasks.show', $t->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    View Task &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-1 text-secondary"></i>
                                No maintenance tasks match the criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tasks->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection
