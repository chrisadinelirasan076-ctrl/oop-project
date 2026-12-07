@extends('layouts.app')

@section('title', 'Repairs & Expenses')
@section('page_title', 'Maintenance Repairs & Cost Tracking')
@section('page_subtitle', 'Review completed technician repairs, audit material expenses, and verify work quality.')

@section('page_actions')
<div class="d-flex align-items-center gap-2">
    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
        Cumulative Repairs Spent: <strong>₱{{ number_format($totalExpenses, 2) }}</strong>
    </span>
</div>
@endsection

@section('content')
<!-- Filter & Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm p-3">
            <form method="GET" action="{{ route('admin.repairs.index') }}" class="d-flex gap-2">
                <select class="form-select form-select-sm" name="verification_status" onchange="this.form.submit()">
                    <option value="">All Verification Statuses</option>
                    <option value="pending_verification" {{ request('verification_status') == 'pending_verification' ? 'selected' : '' }}>Pending Verification ({{ $pendingVerifications }})</option>
                    <option value="verified" {{ request('verification_status') == 'verified' ? 'selected' : '' }}>Verified & Closed</option>
                    <option value="revision_requested" {{ request('verification_status') == 'revision_requested' ? 'selected' : '' }}>Revision Requested</option>
                </select>
                @if(request()->filled('verification_status'))
                    <a href="{{ route('admin.repairs.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                @endif
            </form>
        </div>
    </div>
    <div class="col-12 col-md-6 text-md-end d-flex align-items-center justify-content-md-end gap-2">
        @if($pendingVerifications > 0)
            <div class="alert alert-warning py-1 px-3 mb-0 small d-inline-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><strong>{{ $pendingVerifications }} repair(s)</strong> awaiting administrator sign-off.</span>
            </div>
        @endif
    </div>
</div>

<!-- Repairs Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Task / Report #</th>
                        <th>Classroom & Facility</th>
                        <th>Technician</th>
                        <th>Actions Performed</th>
                        <th>Material Cost</th>
                        <th>Labor Cost</th>
                        <th>Total Cost</th>
                        <th>Verification Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $rec)
                        <tr>
                            <td>
                                <div class="fw-bold">Task #{{ $rec->maintenance_task_id }}</div>
                                <div class="small text-muted" style="font-size: 0.72rem;">{{ $rec->maintenanceTask->damageReport->report_number ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold small">{{ $rec->maintenanceTask->damageReport->classroom->full_location ?? 'N/A' }}</div>
                                <div class="text-muted small">{{ $rec->maintenanceTask->damageReport->category->name ?? 'Facility' }}</div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $rec->technician->name ?? 'N/A' }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">{{ $rec->completed_at ? $rec->completed_at->format('M d, Y') : '' }}</div>
                            </td>
                            <td>
                                <div class="small text-truncate" style="max-width: 200px;" title="{{ $rec->repair_actions }}">
                                    {{ $rec->repair_actions }}
                                </div>
                                <div class="small text-muted">{{ $rec->materials->count() }} spare item(s) used</div>
                            </td>
                            <td class="small">₱{{ number_format($rec->total_material_cost, 2) }}</td>
                            <td class="small">₱{{ number_format($rec->total_labor_cost, 2) }}</td>
                            <td class="fw-bold text-success">₱{{ number_format($rec->total_cost, 2) }}</td>
                            <td>
                                @if($rec->verification_status === 'verified')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-check-circle me-1"></i> Verified
                                    </span>
                                @elseif($rec->verification_status === 'revision_requested')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">
                                        <i class="bi bi-arrow-repeat me-1"></i> Revision Needed
                                    </span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                        <i class="bi bi-hourglass-split me-1"></i> Pending Verify
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.repairs.show', $rec->maintenance_task_id) }}" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    Review & Verify &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle fs-2 d-block mb-1 text-success"></i>
                                No repair records found matching the status filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($records->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $records->links() }}
        </div>
    @endif
</div>
@endsection
