@extends('layouts.app')

@section('title', 'History: ' . $facility->name)
@section('page_title', 'Facility Breakdown History: ' . $facility->name)
@section('page_subtitle', 'Asset Code: ' . $facility->facility_code . ' &bull; Location: ' . $facility->classroom->full_location)

@section('page_actions')
<a href="{{ route('admin.recurring.index') }}" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Back to Recurring Analysis
</a>
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">Total Breakdowns</div>
            <div class="h3 fw-bold text-danger mb-0 mt-1">{{ $reports->count() }} Times</div>
            <div class="small text-muted mt-1">Reported maintenance incidents</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">Cumulative Repair Costs</div>
            <div class="h3 fw-bold text-dark mb-0 mt-1">₱{{ number_format($totalSpent, 2) }}</div>
            <div class="small text-muted mt-1">Calculated via RepairCost</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="text-muted small fw-semibold text-uppercase">Estimated New Replacement</div>
            <div class="h3 fw-bold text-primary mb-0 mt-1">₱{{ number_format($facility->estimated_cost, 2) }}</div>
            <div class="small text-muted mt-1">Original purchase valuation</div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <span class="fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Historical Incident Timeline</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Report Ref #</th>
                        <th>Incident Date</th>
                        <th>Reporter</th>
                        <th>Damage Reported</th>
                        <th>Priority</th>
                        <th>Repair Cost (₱)</th>
                        <th>Final Status</th>
                        <th class="text-end">View</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $r)
                        <tr>
                            <td class="fw-bold">{{ $r->report_number }}</td>
                            <td class="small">{{ $r->created_at->format('M d, Y') }}</td>
                            <td class="small">{{ $r->user->name ?? 'N/A' }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $r->damage_type }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 250px;">{{ $r->description }}</div>
                            </td>
                            <td>
                                <span class="badge badge-priority-{{ $r->priority }} px-2 py-1">{{ ucfirst($r->priority) }}</span>
                            </td>
                            <td class="fw-bold text-success">
                                ₱{{ number_format($r->maintenanceTask && $r->maintenanceTask->repairRecord ? $r->maintenanceTask->repairRecord->total_cost : 0, 2) }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $r->getStatusBadgeClass() }} px-2 py-1">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('reports.show', $r->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                    <i class="bi bi-eye"></i> Details
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
