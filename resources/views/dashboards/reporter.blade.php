@extends('layouts.app')

@section('title', 'Reporter Portal')
@section('page_title', 'Student & Faculty Damage Reporting Portal')
@section('page_subtitle', 'Report classroom facility damages, track the repair progress of your submitted issues, and receive live updates.')

@section('page_actions')
<a href="{{ route('reports.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm px-3">
    <i class="bi bi-plus-circle-fill"></i>
    <span>Submit Damage Report</span>
</a>
@endsection

@section('content')
<!-- Reporter CTA Banner -->
<div class="card border-0 text-white mb-4 shadow-sm" style="background: linear-gradient(135deg, #1e3a8a 0%, #0284c7 100%);">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h4 class="fw-bold mb-2">Spotted a damaged facility in your classroom?</h4>
                <p class="mb-3 text-white-50">Help maintain a safe and productive campus environment. Report broken electric fans, faulty lighting, flickering projectors, cracked desks, or damaged doors.</p>
                <a href="{{ route('reports.create') }}" class="btn btn-light text-primary fw-bold px-4 py-2 shadow-sm">
                    <i class="bi bi-camera-fill me-1"></i> Submit Report with Photo
                </a>
            </div>
            <div class="col-md-4 text-center d-none d-md-block">
                <i class="bi bi-building-gear display-3 text-white-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">Total Submitted</div>
            <div class="h3 fw-bold text-dark mb-0 mt-1">{{ $totalSubmitted }}</div>
            <div class="small text-muted mt-1">My reported issues</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">Pending Review</div>
            <div class="h3 fw-bold text-warning mb-0 mt-1">{{ $pendingCount }}</div>
            <div class="small text-muted mt-1">Under admin evaluation</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">In Progress / Assigned</div>
            <div class="h3 fw-bold text-info mb-0 mt-1">{{ $inProgressCount }}</div>
            <div class="small text-muted mt-1">Technician assigned</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card border-success-subtle">
            <div class="text-muted small fw-semibold text-uppercase">Completed & Fixed</div>
            <div class="h3 fw-bold text-success mb-0 mt-1">{{ $completedCount }}</div>
            <div class="small text-muted mt-1">Repairs completed</div>
        </div>
    </div>
</div>

<!-- My Reports Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-primary"></i>My Submitted Damage Reports</span>
        <a href="{{ route('reports.index') }}" class="btn btn-sm btn-light border py-0 px-2 small">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Reference #</th>
                        <th>Classroom & Location</th>
                        <th>Facility Category</th>
                        <th>Damage Details</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentReports as $rep)
                        <tr>
                            <td class="fw-bold">
                                <a href="{{ route('reports.show', $rep->id) }}" class="text-decoration-none">
                                    {{ $rep->report_number }}
                                </a>
                                <div class="text-muted small" style="font-size: 0.72rem;">{{ $rep->created_at->format('M d, Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $rep->classroom->full_location }}</div>
                                @if($rep->location_details)
                                    <div class="text-muted small">{{ $rep->location_details }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi {{ $rep->category->icon ?? 'bi-tools' }} me-1"></i>
                                    {{ $rep->category->name }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $rep->damage_type }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 260px;">{{ $rep->description }}</div>
                            </td>
                            <td>
                                <span class="badge badge-priority-{{ $rep->priority }} px-2 py-1">
                                    {{ ucfirst($rep->priority) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $rep->getStatusBadgeClass() }} px-2 py-1">
                                    {{ ucfirst(str_replace('_', ' ', $rep->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('reports.show', $rep->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Report Status">
                                    <i class="bi bi-eye"></i> Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted small">
                                <i class="bi bi-clipboard-x fs-2 d-block mb-2 text-muted"></i>
                                You have not submitted any facility damage reports yet.
                                <div class="mt-2">
                                    <a href="{{ route('reports.create') }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i> Report an Issue
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
