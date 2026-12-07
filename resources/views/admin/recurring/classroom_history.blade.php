@extends('layouts.app')

@section('title', 'History: Room ' . $classroom->room_number)
@section('page_title', 'Classroom Damage Log: Room ' . $classroom->room_number)
@section('page_subtitle', ($classroom->building->name ?? 'Building') . ' &bull; Level ' . $classroom->floor_level . ' &bull; Cumulative Spent: ₱' . number_format($totalSpent, 2))

@section('page_actions')
<a href="{{ route('admin.recurring.index') }}" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Back to Recurring Analysis
</a>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>All Historical Issues in Room {{ $classroom->room_number }}</span>
        <span class="badge bg-primary">{{ $reports->count() }} Total Incidents</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Report Number</th>
                        <th>Incident Date</th>
                        <th>Facility Category</th>
                        <th>Specific Item</th>
                        <th>Damage Summary</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Repair Cost (₱)</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td class="fw-bold">{{ $r->report_number }}</td>
                            <td class="small">{{ $r->created_at->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $r->category->name }}</span>
                            </td>
                            <td class="small">{{ $r->facility->name ?? 'General Room Facility' }}</td>
                            <td class="small fw-semibold">{{ $r->damage_type }}</td>
                            <td>
                                <span class="badge badge-priority-{{ $r->priority }} px-2 py-1">{{ ucfirst($r->priority) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $r->getStatusBadgeClass() }} px-2 py-1">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                            </td>
                            <td class="fw-bold text-success">
                                ₱{{ number_format($r->maintenanceTask && $r->maintenanceTask->repairRecord ? $r->maintenanceTask->repairRecord->total_cost : 0, 2) }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('reports.show', $r->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                    <i class="bi bi-eye"></i> Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No damage reports for this classroom.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
