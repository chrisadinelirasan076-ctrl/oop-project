@extends('layouts.app')

@section('title', 'Export Reports')
@section('page_title', 'Filterable Maintenance Reports & Export')
@section('page_subtitle', 'Filter by date range, building, room, category, priority, status, and technician. Export polymorphically to CSV or Printable PDF/HTML.')

@section('content')
<!-- Filter & Export Controls Card -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-funnel text-primary me-2"></i>Filter Criteria</span>
        <div class="d-flex gap-2">
            <!-- Polymorphic Export Buttons -->
            <button type="submit" form="filterForm" name="export" value="csv" class="btn btn-sm btn-success d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i> Export to CSV
            </button>
            <button type="submit" form="filterForm" name="export" value="print" formtarget="_blank" class="btn btn-sm btn-secondary d-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-printer-fill"></i> Printable PDF / HTML
            </button>
        </div>
    </div>
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.reports.export') }}" id="filterForm" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Start Date</label>
                <input type="date" class="form-control form-control-sm" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">End Date</label>
                <input type="date" class="form-control form-control-sm" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">School Building</label>
                <select class="form-select form-select-sm" name="building_id">
                    <option value="">All Buildings</option>
                    @foreach($buildings as $b)
                        <option value="{{ $b->id }}" {{ request('building_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Facility Category</label>
                <select class="form-select form-select-sm" name="category_id">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Priority</label>
                <select class="form-select form-select-sm" name="priority">
                    <option value="">All Priorities</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select class="form-select form-select-sm" name="status">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Assigned Technician</label>
                <select class="form-select form-select-sm" name="technician_id">
                    <option value="">All Technicians</option>
                    @foreach($technicians as $t)
                        <option value="{{ $t->id }}" {{ request('technician_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="bi bi-funnel-fill me-1"></i> Apply Filter
                </button>
                <a href="{{ route('admin.reports.export') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Filtered Results Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-table me-2 text-primary"></i>Filtered Report Results ({{ $reports->total() }})</span>
        <span class="badge bg-light text-dark border">Page {{ $reports->currentPage() }} of {{ $reports->lastPage() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Report Number</th>
                        <th>Date</th>
                        <th>Reporter</th>
                        <th>Classroom</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Technician</th>
                        <th class="text-end">Repair Cost (₱)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td class="fw-bold">
                                <a href="{{ route('reports.show', $r->id) }}" class="text-decoration-none">
                                    {{ $r->report_number }}
                                </a>
                            </td>
                            <td class="small">{{ $r->created_at->format('Y-m-d') }}</td>
                            <td class="small">{{ $r->user->name ?? 'N/A' }}</td>
                            <td class="small">{{ $r->classroom->full_location }}</td>
                            <td class="small">{{ $r->category->name }}</td>
                            <td>
                                <span class="badge badge-priority-{{ $r->priority }} px-2 py-1">{{ ucfirst($r->priority) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $r->getStatusBadgeClass() }} px-2 py-1">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                            </td>
                            <td class="small">{{ $r->maintenanceTask && $r->maintenanceTask->assignedTechnician ? $r->maintenanceTask->assignedTechnician->name : 'Unassigned' }}</td>
                            <td class="text-end fw-bold text-success">
                                ₱{{ number_format($r->maintenanceTask && $r->maintenanceTask->repairRecord ? $r->maintenanceTask->repairRecord->total_cost : 0, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">No records match the specified filters.</td>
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
