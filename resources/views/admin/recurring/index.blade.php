@extends('layouts.app')

@section('title', 'Recurring Damage Analysis')
@section('page_title', 'Recurring Facility Damage & Equipment Replacement Advisory')
@section('page_subtitle', 'Identify equipment with chronic breakdowns, compare cumulative repair costs vs replacement value, and make data-driven replacement decisions.')

@section('content')
<!-- Informative Advisory Card -->
<div class="card mb-4 border-0 shadow-sm border-start border-primary border-4 bg-light">
    <div class="card-body p-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-lightbulb-fill text-primary fs-4"></i>
            <div>
                <strong class="text-dark">Decision Engine Logic (Repair vs Replace):</strong>
                <p class="small text-muted mb-0">Equipment with cumulative repair costs exceeding 70% of replacement value or experiencing 4+ breakdowns is automatically flagged as <strong class="text-danger">RECOMMEND REPLACEMENT</strong> to prevent wasteful maintenance expenditure.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Equipment with Recurring Issues -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-cpu me-2 text-danger"></i>Chronic Facility Equipment Breakdowns</span>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                    {{ $recurringFacilities->total() }} Equipment Tracked
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Facility Code & Name</th>
                                <th>Classroom Location</th>
                                <th>Category</th>
                                <th class="text-center">Breakdown Count</th>
                                <th class="text-end">Cumulative Spent (₱)</th>
                                <th class="text-end">Est. Replacement (₱)</th>
                                <th>System Recommendation</th>
                                <th class="text-end">History</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recurringFacilities as $fac)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $fac->name }}</div>
                                        <span class="badge bg-secondary-subtle text-dark border">{{ $fac->facility_code }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold small">{{ $fac->classroom->full_location }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi {{ $fac->category->icon ?? 'bi-tools' }} me-1"></i>
                                            {{ $fac->category->name }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger rounded-pill px-3 py-1 fs-6">
                                            {{ $fac->damage_reports_count }}x
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold text-danger">
                                        ₱{{ number_format($fac->total_spent, 2) }}
                                    </td>
                                    <td class="text-end small text-muted">
                                        ₱{{ number_format($fac->replacement_cost, 2) }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $fac->recommendation_badge }} px-2 py-1 mb-1 d-inline-block">
                                            {{ $fac->recommendation }}
                                        </span>
                                        <div class="small text-muted" style="font-size: 0.72rem; max-width: 260px;">
                                            {{ $fac->recommendation_reason }}
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.recurring.facility_history', $fac->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="View Breakdown History">
                                            <i class="bi bi-clock-history"></i> Audit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-shield-check text-success fs-3 d-block mb-1"></i>
                                        No facilities have experienced repeat breakdown counts (&gt;= 2 reports) yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Classrooms with Multiple Issues -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-door-closed me-2 text-warning"></i>Classrooms with Multiple Defect Incidents</span>
                <span class="badge bg-warning-subtle text-dark border">{{ $recurringClassrooms->count() }} Classrooms</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Classroom</th>
                                <th>School Building</th>
                                <th>Floor Level</th>
                                <th>Capacity</th>
                                <th class="text-center">Total Incidents</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recurringClassrooms as $rc)
                                <tr>
                                    <td class="fw-bold">Room {{ $rc->room_number }} {{ $rc->name ? '('.$rc->name.')' : '' }}</td>
                                    <td>{{ $rc->building->name ?? 'N/A' }} ({{ $rc->building->code ?? '' }})</td>
                                    <td>Level {{ $rc->floor_level }}</td>
                                    <td>{{ $rc->capacity }} seats</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger rounded-pill px-3 py-1">
                                            {{ $rc->damage_reports_count }} Incidents Reported
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.recurring.classroom_history', $rc->id) }}" class="btn btn-sm btn-outline-secondary py-1 px-2">
                                            Classroom Timeline &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No classrooms currently exceed repeat incident thresholds.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
