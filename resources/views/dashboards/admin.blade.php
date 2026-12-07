@extends('layouts.app')

@section('title', 'Administrator Dashboard')
@section('page_title', 'School Facility Maintenance Overview')
@section('page_subtitle', 'Real-time monitoring of facility damage reports, maintenance task progress, and recurring repair expenses.')

@section('page_actions')
<div class="d-flex gap-2">
    <a href="{{ route('admin.reports.export') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-download"></i> Export Data
    </a>
    <a href="{{ route('reports.create') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-plus-circle"></i> Log Damage Report
    </a>
</div>
@endsection

@section('content')

@if(auth()->user()->isSystemAdmin())
<!-- System Administrator Master Command Panel -->
<div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden" style="background: linear-gradient(135deg, #092c4c 0%, #0c3860 100%); color: white;">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <span class="p-3 rounded-circle" style="background: rgba(0, 168, 255, 0.2); border: 1px solid rgba(0, 168, 255, 0.4);">
                    <i class="bi bi-shield-lock-fill fs-3" style="color: #00a8ff;"></i>
                </span>
                <div>
                    <h5 class="fw-bold mb-1 text-white">System Administrator Command Center</h5>
                    <p class="text-white-50 small mb-0">Full administrative authority over users, role provisioning, facility registries, system configurations, and activity audit trails.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-light fw-semibold text-primary d-flex align-items-center gap-1 shadow-sm">
                    <i class="bi bi-person-plus-fill"></i> Provision User
                </a>
                <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-light d-flex align-items-center gap-1">
                    <i class="bi bi-sliders"></i> Configure Settings
                </a>
            </div>
        </div>

        <!-- 4 Core Pillars of System Administrator Authority -->
        <div class="row g-3 pt-2 border-top border-white border-opacity-10">
            <!-- 1. User Accounts & Roles -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-white-50 fw-semibold text-uppercase" style="font-size: 0.72rem;">User Accounts &amp; Roles</span>
                        <i class="bi bi-people-fill text-info fs-5"></i>
                    </div>
                    <div class="h4 fw-bold text-white mb-2">{{ number_format($totalUsers ?? 0) }} Users</div>
                    <div class="d-flex flex-wrap gap-1 mb-3" style="font-size: 0.68rem;">
                        <span class="badge bg-danger-subtle text-danger">SysAdmin: {{ $userCountsByRole['system_admin'] ?? 0 }}</span>
                        <span class="badge bg-primary-subtle text-primary">SchoolAdmin: {{ $userCountsByRole['school_admin'] ?? 0 }}</span>
                        <span class="badge bg-warning-subtle text-warning-emphasis">Maint: {{ $userCountsByRole['maintenance'] ?? 0 }}</span>
                        <span class="badge bg-success-subtle text-success">Students/Faculty: {{ $userCountsByRole['student_teacher'] ?? 0 }}</span>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="small fw-semibold text-info text-decoration-none d-flex align-items-center gap-1">
                        Manage Users &amp; Roles <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- 2. Infrastructure Registry -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-white-50 fw-semibold text-uppercase" style="font-size: 0.72rem;">Campus Facility Registry</span>
                        <i class="bi bi-buildings-fill text-warning fs-5"></i>
                    </div>
                    <div class="h4 fw-bold text-white mb-2">{{ number_format($totalFacilities ?? 0) }} Equipment</div>
                    <div class="small text-white-50 mb-3" style="font-size: 0.75rem;">
                        {{ $totalBuildings ?? 0 }} Buildings &bull; {{ $totalClassrooms ?? 0 }} Classrooms &bull; Equipment Records
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.facilities.index') }}" class="small fw-semibold text-warning text-decoration-none">
                            Equipment <i class="bi bi-arrow-right"></i>
                        </a>
                        <span class="text-white-50">&bull;</span>
                        <a href="{{ route('admin.buildings.index') }}" class="small fw-semibold text-warning text-decoration-none">
                            Buildings
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. System Operational Settings -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-white-50 fw-semibold text-uppercase" style="font-size: 0.72rem;">System Configurations</span>
                        <i class="bi bi-sliders text-success fs-5"></i>
                    </div>
                    <div class="h4 fw-bold text-white mb-2">Active</div>
                    <div class="small text-white-50 mb-3" style="font-size: 0.75rem;">
                        SLA turnaround, emergency hotlines, hazard escalation &amp; broadcast banners.
                    </div>
                    <a href="{{ route('admin.settings.index') }}" class="small fw-semibold text-success text-decoration-none d-flex align-items-center gap-1">
                        Configure System Settings <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- 4. Security & Activity Logs -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="p-3 rounded-3 h-100" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-white-50 fw-semibold text-uppercase" style="font-size: 0.72rem;">Immutable Audit Trail</span>
                        <i class="bi bi-journal-check text-danger fs-5"></i>
                    </div>
                    <div class="h4 fw-bold text-white mb-2">Logged</div>
                    <div class="small text-white-50 mb-3" style="font-size: 0.75rem;">
                        Full IP &amp; agent tracking on all user logins, role modifications &amp; repairs.
                    </div>
                    <a href="{{ route('admin.logs.index') }}" class="small fw-semibold text-danger text-decoration-none d-flex align-items-center gap-1">
                        Review Activity Logs <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- KPI Stat Cards Row -->
<div class="row g-3 mb-4">
    <!-- Total Damage Reports -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Total Reports</div>
                    <div class="h3 fw-bold text-dark mb-0 mt-1">{{ number_format($totalReports) }}</div>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-clipboard2-data"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">
                <span class="text-primary fw-semibold">{{ $pendingReports }}</span> pending review
            </div>
        </div>
    </div>

    <!-- Critical / High Priority -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card border-danger-subtle">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-danger small fw-semibold text-uppercase">Critical & High Priority</div>
                    <div class="h3 fw-bold text-danger mb-0 mt-1">{{ number_format($criticalHighReports) }}</div>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">
                Requires urgent maintenance attention
            </div>
        </div>
    </div>

    <!-- Ongoing Repairs -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Ongoing Repairs</div>
                    <div class="h3 fw-bold text-warning mb-0 mt-1">{{ number_format($ongoingRepairs) }}</div>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-tools"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">
                <span class="text-success fw-semibold">{{ $completedRepairs }}</span> repairs completed
            </div>
        </div>
    </div>

    <!-- Total Repair Expenses (₱) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card border-success-subtle">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Maintenance Expenses</div>
                    <div class="h3 fw-bold text-success mb-0 mt-1">₱{{ number_format($totalExpenses, 2) }}</div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
            <div class="mt-2 text-muted small">
                Total itemized parts, materials & labor costs
            </div>
        </div>
    </div>
</div>

<!-- Charts & Recurring Alert Row -->
<div class="row g-3 mb-4">
    <!-- Category Breakdown Chart -->
    <div class="col-12 col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-line me-2 text-primary"></i>Damage Reports by Facility Category</span>
                <span class="badge bg-light text-muted border">Live Analytics</span>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" style="max-height: 260px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Priority Breakdown Chart -->
    <div class="col-12 col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pie-chart me-2 text-primary"></i>Reports by Urgency Priority</span>
                <span class="badge bg-light text-muted border">Distribution</span>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="width: 240px; height: 240px;">
                    <canvas id="priorityChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recurring Damage Highlight & Recent Reports -->
<div class="row g-3">
    <!-- Recurring Damage Warning Card -->
    <div class="col-12 col-xl-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center bg-danger-subtle text-danger border-bottom-0">
                <span class="fw-bold"><i class="bi bi-arrow-repeat me-2"></i>Classrooms with Recurring Damage</span>
                <a href="{{ route('admin.recurring.index') }}" class="btn btn-sm btn-outline-danger py-0 px-2 small">Full Analysis</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Classroom</th>
                                <th>Building</th>
                                <th class="text-center">Repeated Incidents</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recurringClassrooms as $rc)
                                <tr>
                                    <td class="fw-bold">Room {{ $rc->room_number }}</td>
                                    <td class="small text-muted">{{ $rc->building->name ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-danger rounded-pill px-2 py-1">
                                            {{ $rc->damage_reports_count }} Reports
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.recurring.classroom_history', $rc->id) }}" class="btn btn-sm btn-light border py-1 px-2" title="View History">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">
                                        <i class="bi bi-check2-circle text-success fs-4 d-block mb-1"></i>
                                        No recurring classroom facility damages recorded.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Damage Reports Table -->
    <div class="col-12 col-xl-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Latest Damage Submissions</span>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-light border py-0 px-2 small">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Ref #</th>
                                <th>Location & Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReports as $rep)
                                <tr>
                                    <td>
                                        <a href="{{ route('reports.show', $rep->id) }}" class="fw-semibold text-decoration-none">
                                            {{ $rep->report_number }}
                                        </a>
                                        @if($rep->is_safety_hazard)
                                            <span class="badge bg-danger ms-1" title="Safety Hazard"><i class="bi bi-exclamation-triangle"></i></span>
                                        @endif
                                        <div class="small text-muted" style="font-size: 0.72rem;">{{ $rep->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold">{{ $rep->classroom->full_location }}</div>
                                        <div class="small text-muted">{{ $rep->category->name ?? 'General' }} &bull; {{ Str::limit($rep->damage_type, 28) }}</div>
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
                                        <a href="{{ route('reports.show', $rep->id) }}" class="btn btn-sm btn-outline-primary py-1 px-2" title="Review Report">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted small">
                                        No recent damage reports found.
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Category Chart
        const catCtx = document.getElementById('categoryChart').getContext('2d');
        const catLabels = {!! json_encode($categoryCounts->pluck('name')) !!};
        const catData = {!! json_encode($categoryCounts->pluck('count')) !!};

        new Chart(catCtx, {
            type: 'bar',
            data: {
                labels: catLabels,
                datasets: [{
                    label: 'Reported Issues',
                    data: catData,
                    backgroundColor: '#0284c7',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });

        // Priority Chart
        const priCtx = document.getElementById('priorityChart').getContext('2d');
        const priData = {!! json_encode(array_values($priorityCounts)) !!};

        new Chart(priCtx, {
            type: 'doughnut',
            data: {
                labels: ['Low', 'Medium', 'High', 'Critical'],
                datasets: [{
                    data: priData,
                    backgroundColor: ['#94a3b8', '#0284c7', '#f97316', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>
@endpush
