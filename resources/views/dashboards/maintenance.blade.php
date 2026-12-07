@extends('layouts.app')

@section('title', 'Maintenance Personnel Dashboard')
@section('page_title', 'My Maintenance Workdesk')
@section('page_subtitle', 'View your assigned repair tasks, update operational progress, and submit completed work for verification.')

@section('page_actions')
<a href="{{ route('maintenance.tasks.index') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-sm">
    <i class="bi bi-list-task"></i> View All My Tasks
</a>
@endsection

@section('content')
<!-- KPI Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">Assigned / New</div>
            <div class="h3 fw-bold text-primary mb-0 mt-1">{{ $assignedTasks }}</div>
            <div class="small text-muted mt-1">Pending start</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">In Progress</div>
            <div class="h3 fw-bold text-info mb-0 mt-1">{{ $inProgress }}</div>
            <div class="small text-muted mt-1">Actively being repaired</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">On Hold</div>
            <div class="h3 fw-bold text-warning mb-0 mt-1">{{ $onHold }}</div>
            <div class="small text-muted mt-1">Awaiting parts / approval</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-success-subtle">
            <div class="text-muted small fw-semibold text-uppercase">Completed</div>
            <div class="h3 fw-bold text-success mb-0 mt-1">{{ $completed }}</div>
            <div class="small text-muted mt-1">Finished / Verified</div>
        </div>
    </div>
</div>

<!-- Urgent Priorities Warning Banner if any -->
@if($urgentTasks->count() > 0)
    <div class="alert alert-danger shadow-sm border-danger-subtle mb-4">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-exclamation-octagon-fill fs-5 text-danger"></i>
            <strong class="h6 mb-0">Urgent Critical / High Priority Tasks Assigned to You ({{ $urgentTasks->count() }})</strong>
        </div>
        <p class="small mb-2">The following tasks pose potential safety risks or affect essential classroom operations. Please address them immediately.</p>
        <div class="list-group list-group-flush bg-transparent">
            @foreach($urgentTasks as $ut)
                <div class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-danger border-opacity-25 py-2">
                    <div>
                        <span class="badge bg-danger me-2">{{ strtoupper($ut->damageReport->priority) }}</span>
                        <strong>Task #{{ $ut->id }}</strong>: {{ $ut->damageReport->damage_type }} &bull;
                        <span class="text-muted small">{{ $ut->damageReport->classroom->full_location }}</span>
                    </div>
                    <a href="{{ route('maintenance.tasks.show', $ut->id) }}" class="btn btn-sm btn-danger py-0 px-2 small">
                        Open Task &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Assigned Tasks List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-wrench-adjustable me-2 text-primary"></i>Current Assigned Repair Tasks</span>
        <span class="badge bg-light text-muted border">{{ $tasks->count() }} Tasks</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Task #</th>
                        <th>Classroom & Facility</th>
                        <th>Damage Description</th>
                        <th>Target Deadline</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td class="fw-bold">
                                #{{ $task->id }}
                                <div class="small text-muted" style="font-size: 0.72rem;">{{ $task->damageReport->report_number }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $task->damageReport->classroom->full_location }}</div>
                                <div class="text-muted small">{{ $task->damageReport->category->name }}</div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $task->damageReport->damage_type }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 280px;">{{ $task->damageReport->description }}</div>
                            </td>
                            <td class="small">
                                <i class="bi bi-calendar-event me-1 text-muted"></i>
                                {{ $task->expected_completion_date ? $task->expected_completion_date->format('M d, Y') : 'Not set' }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $task->getStatusBadgeClass() }} px-2 py-1">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('maintenance.tasks.show', $task->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    Manage Task <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                <i class="bi bi-check-circle text-success fs-3 d-block mb-1"></i>
                                You have no pending maintenance tasks assigned at this moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
