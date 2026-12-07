@extends('layouts.app')

@section('title', 'Damage Reports')
@section('page_title', auth()->user()->isStudentTeacher() ? 'My Submitted Reports' : 'Classroom Facility Damage Reports')
@section('page_subtitle', 'Browse, filter, and track all reported facility defects across campus buildings.')

@section('page_actions')
<a href="{{ route('reports.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm px-3">
    <i class="bi bi-plus-circle"></i> Submit Report
</a>
@endsection

@section('content')
<!-- Filter Card -->
<div class="card mb-4 border-0 shadow-sm">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-center">
            <!-- Search -->
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search ref, room, keyword...">
                </div>
            </div>

            <!-- Building Filter -->
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" name="building_id">
                    <option value="">All Buildings</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" {{ request('building_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->code }} - {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Category Filter -->
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" name="category_id">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Priority Filter -->
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" name="priority">
                    <option value="">All Priorities</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" name="status">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100" title="Apply Filter">
                    <i class="bi bi-funnel-fill"></i>
                </button>
                @if(request()->anyFilled(['search', 'building_id', 'category_id', 'priority', 'status']))
                    <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Reports Table Card -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Report Number</th>
                        <th>Classroom Location</th>
                        <th>Facility Category</th>
                        <th>Damage Summary</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned Tech</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td>
                                <a href="{{ route('reports.show', $r->id) }}" class="fw-bold text-decoration-none">
                                    {{ $r->report_number }}
                                </a>
                                @if($r->is_safety_hazard)
                                    <span class="badge bg-danger ms-1" title="Critical Safety Hazard!"><i class="bi bi-exclamation-triangle"></i> HAZARD</span>
                                @endif
                                <div class="text-muted small" style="font-size: 0.72rem;">{{ $r->created_at->format('M d, Y h:i A') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $r->classroom->full_location }}</div>
                                @if($r->location_details)
                                    <div class="text-muted small">{{ Str::limit($r->location_details, 30) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi {{ $r->category->icon ?? 'bi-tools' }} me-1 text-primary"></i>
                                    {{ $r->category->name }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $r->damage_type }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 240px;">{{ $r->description }}</div>
                            </td>
                            <td>
                                <span class="badge badge-priority-{{ $r->priority }} px-2 py-1">
                                    {{ ucfirst($r->priority) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $r->getStatusBadgeClass() }} px-2 py-1">
                                    {{ ucfirst(str_replace('_', ' ', $r->status)) }}
                                </span>
                            </td>
                            <td class="small">
                                @if($r->maintenanceTask && $r->maintenanceTask->assignedTechnician)
                                    <div class="fw-semibold">{{ $r->maintenanceTask->assignedTechnician->name }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ ucfirst(str_replace('_', ' ', $r->maintenanceTask->status)) }}</div>
                                @else
                                    <span class="text-muted fst-italic">Unassigned</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('reports.show', $r->id) }}" class="btn btn-outline-primary" title="View Report">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @can('update', $r)
                                        <a href="{{ route('reports.edit', $r->id) }}" class="btn btn-outline-secondary" title="Edit Report">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                No damage reports match the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($reports->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
