@extends('layouts.app')

@section('title', 'Maintenance Task #' . $task->id)
@section('page_title', 'Maintenance Task #' . $task->id)
@section('page_subtitle', 'Target Completion: ' . ($task->expected_completion_date ? $task->expected_completion_date->format('F d, Y') : 'N/A') . ' &bull; Status: ' . ucfirst(str_replace('_', ' ', $task->status)))

@section('page_actions')
<div class="d-flex gap-2">
    <a href="{{ route('maintenance.tasks.index') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Task List
    </a>
    <a href="{{ route('reports.show', $task->damageReport->id) }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
        <i class="bi bi-file-text"></i> Linked Report
    </a>
</div>
@endsection

@section('content')
<!-- Task Operations Banner -->
<div class="card mb-4 border-0 shadow-sm bg-white">
    <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-{{ $task->getStatusBadgeClass() }} fs-6 px-3 py-2">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
            <div>
                <div class="fw-bold text-dark">Assigned Technician: {{ $task->assignedTechnician->name ?? 'Unassigned' }}</div>
                <div class="small text-muted">Assigned on {{ $task->assigned_at ? $task->assigned_at->format('M d, Y h:i A') : 'N/A' }} by {{ $task->assignedAdmin->name ?? 'Admin' }}</div>
            </div>
        </div>

        <!-- Status Action Buttons for Technician or Admin -->
        @can('updateStatus', $task)
            <div class="d-flex flex-wrap gap-2">
                @if($task->status === \App\Models\MaintenanceTask::STATUS_ASSIGNED)
                    <form method="POST" action="{{ route('maintenance.tasks.update_status', $task->id) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="btn btn-sm btn-primary shadow-sm">
                            <i class="bi bi-play-circle me-1"></i> Start Work (In Progress)
                        </button>
                    </form>
                    <button type="button" class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#holdModal">
                        <i class="bi bi-pause-circle me-1"></i> Put On Hold
                    </button>
                    <a href="{{ route('maintenance.tasks.complete_form', $task->id) }}" class="btn btn-sm btn-success fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Mark Completed
                    </a>
                @endif

                @if($task->status === \App\Models\MaintenanceTask::STATUS_IN_PROGRESS)
                    <!-- Put on hold button -->
                    <button type="button" class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#holdModal">
                        <i class="bi bi-pause-circle me-1"></i> Place on Hold
                    </button>

                    <!-- Revert to Assigned button -->
                    <form method="POST" action="{{ route('maintenance.tasks.update_status', $task->id) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="assigned">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Revert to Assigned
                        </button>
                    </form>

                    <!-- Complete Work Button -->
                    <a href="{{ route('maintenance.tasks.complete_form', $task->id) }}" class="btn btn-sm btn-success fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Finalize &amp; Mark Completed
                    </a>
                @endif

                @if($task->status === \App\Models\MaintenanceTask::STATUS_ON_HOLD)
                    <form method="POST" action="{{ route('maintenance.tasks.update_status', $task->id) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="btn btn-sm btn-success shadow-sm">
                            <i class="bi bi-arrow-repeat me-1"></i> Resume Work (In Progress)
                        </button>
                    </form>

                    <form method="POST" action="{{ route('maintenance.tasks.update_status', $task->id) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="assigned">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Revert to Assigned
                        </button>
                    </form>

                    <a href="{{ route('maintenance.tasks.complete_form', $task->id) }}" class="btn btn-sm btn-outline-success fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Mark Completed
                    </a>
                @endif
            </div>
        @endcan
    </div>
</div>

@if($task->status === \App\Models\MaintenanceTask::STATUS_ON_HOLD && $task->hold_reason)
    <div class="alert alert-warning shadow-sm border-warning mb-4">
        <strong><i class="bi bi-pause-circle-fill me-1"></i>Task On Hold Reason:</strong>
        <p class="mb-0 small mt-1">{{ $task->hold_reason }}</p>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Damage Details & Repair Work Record -->
    <div class="col-12 col-lg-8">
        <!-- Damage Problem Details -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Reported Damage Details</span>
                <span class="badge badge-priority-{{ $task->damageReport->priority }} px-3 py-1">
                    Priority: {{ ucfirst($task->damageReport->priority) }}
                </span>
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-2">{{ $task->damageReport->damage_type }}</h5>
                <p class="text-secondary leading-relaxed mb-4">{{ $task->damageReport->description }}</p>

                <div class="row g-3 p-3 bg-light rounded border mb-3">
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase">Classroom Location</div>
                        <div class="fw-bold">{{ $task->damageReport->classroom->full_location }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase">Equipment / Category</div>
                        <div class="fw-bold">{{ $task->damageReport->category->name }}</div>
                        @if($task->damageReport->facility)
                            <div class="small text-muted">{{ $task->damageReport->facility->name }} ({{ $task->damageReport->facility->facility_code }})</div>
                        @endif
                    </div>
                </div>

                @if($task->damageReport->photo_path)
                    <div class="mb-3">
                        <h6 class="small fw-bold text-muted text-uppercase mb-2">Original Damage Photo</h6>
                        <div class="text-center bg-light p-2 rounded border">
                            <img src="{{ asset('storage/' . $task->damageReport->photo_path) }}" alt="Damage" class="img-fluid rounded" style="max-height: 280px;">
                        </div>
                    </div>
                @endif

                @if($task->instructions)
                    <div class="p-3 bg-primary-subtle border border-primary-subtle rounded text-dark small mt-3">
                        <strong><i class="bi bi-info-circle me-1 text-primary"></i>Admin Instructions:</strong>
                        <p class="mb-0 mt-1">{{ $task->instructions }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Finished Repair Record -->
        @if($task->repairRecord)
            @php $record = $task->repairRecord; @endphp
            <div class="card shadow-sm border-0 border-top border-success border-4 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Completed Repair Documentation</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        {{ ucfirst(str_replace('_', ' ', $record->verification_status)) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold small text-muted text-uppercase">Technician Findings</h6>
                            <p class="small text-dark mb-0">{{ $record->inspection_findings }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold small text-muted text-uppercase">Actions Taken</h6>
                            <p class="small text-dark mb-0">{{ $record->repair_actions }}</p>
                        </div>
                    </div>

                    <!-- Before & After Photos -->
                    @if($record->before_photo_path || $record->after_photo_path)
                        <div class="row g-3 mb-4">
                            @if($record->before_photo_path)
                                <div class="col-6 text-center">
                                    <div class="small fw-bold text-muted mb-1">Before Repair</div>
                                    <img src="{{ asset('storage/' . $record->before_photo_path) }}" alt="Before" class="img-fluid rounded border" style="max-height: 160px;">
                                </div>
                            @endif
                            @if($record->after_photo_path)
                                <div class="col-6 text-center">
                                    <div class="small fw-bold text-muted mb-1">After Repair</div>
                                    <img src="{{ asset('storage/' . $record->after_photo_path) }}" alt="After" class="img-fluid rounded border" style="max-height: 160px;">
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Cost Breakdown -->
                    <h6 class="fw-bold small text-muted text-uppercase mb-2">Cost & Materials Breakdown</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Material Name</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Unit Cost (₱)</th>
                                    <th class="text-end">Total (₱)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($record->materials as $mat)
                                    <tr>
                                        <td>{{ $mat->material_name }}</td>
                                        <td class="text-center">{{ number_format($mat->quantity, 2) }} {{ $mat->unit }}</td>
                                        <td class="text-end">₱{{ number_format($mat->unit_cost, 2) }}</td>
                                        <td class="text-end fw-semibold">₱{{ number_format($mat->total_cost, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted small">No spare materials billed.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Materials:</th>
                                    <th class="text-end">₱{{ number_format($record->total_material_cost, 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end">Labor Cost:</th>
                                    <th class="text-end">₱{{ number_format($record->total_labor_cost, 2) }}</th>
                                </tr>
                                <tr class="table-success">
                                    <th colspan="3" class="text-end fw-bold">Total Cost:</th>
                                    <th class="text-end fw-bold">₱{{ number_format($record->total_cost, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: Status & Timeline -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <span class="fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Task Timeline</span>
            </div>
            <div class="card-body p-3">
                <div class="timeline ps-2" style="border-left: 2px solid #e2e8f0;">
                    @forelse($task->statusHistories as $sh)
                        <div class="position-relative mb-3 ps-3">
                            <div class="position-absolute" style="left: -21px; top: 0px;">
                                <div class="bg-primary rounded-circle border border-white" style="width: 10px; height: 10px;"></div>
                            </div>
                            <div class="small fw-bold text-dark">{{ ucfirst(str_replace('_', ' ', $sh->new_status)) }}</div>
                            <div class="small text-muted" style="font-size: 0.75rem;">
                                {{ $sh->created_at->format('M d, Y h:i A') }} &bull; {{ $sh->user->name ?? 'System' }}
                            </div>
                            @if($sh->remarks)
                                <div class="small text-secondary mt-1 bg-light p-2 rounded">{{ $sh->remarks }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted small">No status history yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Put On Hold -->
<div class="modal fade" id="holdModal" tabindex="-1" aria-labelledby="holdModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('maintenance.tasks.update_status', $task->id) }}" class="modal-content">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="on_hold">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="holdModalLabel">Place Task On Hold</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="hold_reason" class="form-label small fw-semibold">Reason for Delay / Pause <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="hold_reason" name="hold_reason" rows="3" required placeholder="e.g. Waiting for replacement capacitor delivery, requires power shutdown during off-hours..."></textarea>
                </div>
                <div class="mb-3">
                    <label for="remarks" class="form-label small fw-semibold">Technician Notes</label>
                    <input type="text" class="form-control" id="remarks" name="remarks" placeholder="Optional notes">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning text-dark fw-bold">Confirm Hold</button>
            </div>
        </form>
    </div>
</div>
@endsection
