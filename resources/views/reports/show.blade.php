@extends('layouts.app')

@section('title', 'Report ' . $report->report_number)
@section('page_title', 'Damage Report: ' . $report->report_number)
@section('page_subtitle', 'Reported on ' . $report->created_at->format('F d, Y \a\t h:i A') . ' by ' . ($report->user->name ?? 'User'))

@section('page_actions')
<div class="d-flex gap-2">
    <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back
    </a>

    @can('update', $report)
        <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
            <i class="bi bi-pencil"></i> Edit
        </a>
    @endcan

    <!-- Admin Review & Assign Buttons -->
    @if(auth()->user()->canManageFacilities())
        @if($report->status === \App\Models\DamageReport::STATUS_PENDING)
            <button type="button" class="btn btn-sm btn-success d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#reviewModal">
                <i class="bi bi-check2-circle"></i> Review & Prioritize
            </button>
        @endif

        @if(in_array($report->status, [\App\Models\DamageReport::STATUS_APPROVED, \App\Models\DamageReport::STATUS_PENDING, \App\Models\DamageReport::STATUS_UNDER_REVIEW]))
            <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#assignModal">
                <i class="bi bi-person-plus-fill"></i> Assign Technician
            </button>
        @endif
    @endif
</div>
@endsection

@section('content')
<!-- Critical Safety Hazard Alert -->
@if($report->is_safety_hazard)
    <div class="alert alert-danger shadow-sm border-danger d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-exclamation-octagon-fill fs-2 text-danger"></i>
        <div>
            <h5 class="alert-heading fw-bold mb-1">CRITICAL SAFETY HAZARD ESCALATION</h5>
            <p class="mb-0 small">This report was flagged as a direct safety hazard to students and teachers. It has been automatically escalated to <strong>CRITICAL PRIORITY</strong> with mandatory 4-hour SLA response dispatch.</p>
        </div>
    </div>
@endif

<!-- Duplicate Report Alert -->
@if($duplicateReports->count() > 0)
    <div class="alert alert-warning shadow-sm border-warning-subtle mb-4">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-copy text-warning-emphasis fs-5"></i>
            <strong class="text-dark">Potential Duplicate Reports Detected ({{ $duplicateReports->count() }})</strong>
        </div>
        <p class="small text-muted mb-2">Other recent reports exist for the same classroom or equipment category. Administrators should check for duplication before dispatching redundant technician orders.</p>
        <ul class="mb-0 small ps-3">
            @foreach($duplicateReports as $dup)
                <li>
                    <a href="{{ route('reports.show', $dup->id) }}" class="fw-semibold">{{ $dup->report_number }}</a>: 
                    {{ $dup->damage_type }} &bull; Status: <span class="badge bg-secondary py-0">{{ ucfirst($dup->status) }}</span> &bull; ({{ $dup->created_at->diffForHumans() }})
                </li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Recurring Damage Warning -->
@if($recurringCount >= 2)
    <div class="alert alert-info shadow-sm border-info-subtle d-flex align-items-center justify-content-between mb-4">
        <div>
            <i class="bi bi-arrow-repeat text-info me-2 fs-5"></i>
            <strong>Recurring Issue Notice:</strong> This classroom/facility has registered <strong>{{ $recurringCount }} total reports</strong>.
        </div>
        @if(auth()->user()->canManageFacilities())
            <a href="{{ route('admin.recurring.classroom_history', $report->classroom_id) }}" class="btn btn-sm btn-outline-info py-0 px-2 small">
                View Recurring Analysis &rarr;
            </a>
        @endif
    </div>
@endif

<div class="row g-4">
    <!-- Main Report Information -->
    <div class="col-12 col-lg-8">
        <!-- Damage Overview Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Incident Summary</span>
                <div class="d-flex gap-2">
                    <span class="badge badge-priority-{{ $report->priority }} px-3 py-2 fs-6">
                        Priority: {{ ucfirst($report->priority) }}
                    </span>
                    <span class="badge bg-{{ $report->getStatusBadgeClass() }} px-3 py-2 fs-6">
                        {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <h4 class="fw-bold text-dark mb-3">{{ $report->damage_type }}</h4>
                <p class="text-secondary leading-relaxed mb-4" style="font-size: 1.05rem;">
                    {{ $report->description }}
                </p>

                <!-- Location & Equipment Metadata -->
                <div class="row g-3 p-3 bg-light rounded border mb-4">
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase fw-semibold">School Building</div>
                        <div class="fw-bold text-dark">{{ $report->classroom->building->name ?? 'N/A' }} ({{ $report->classroom->building->code ?? '' }})</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase fw-semibold">Classroom</div>
                        <div class="fw-bold text-dark">Room {{ $report->classroom->room_number }} {{ $report->classroom->name ? '('.$report->classroom->name.')' : '' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase fw-semibold">Facility Category</div>
                        <div class="fw-semibold text-dark">
                            <i class="bi {{ $report->category->icon ?? 'bi-tools' }} me-1 text-primary"></i>
                            {{ $report->category->name }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small text-uppercase fw-semibold">Equipment / Asset Tag</div>
                        <div class="fw-semibold text-dark">
                            @if($report->facility)
                                {{ $report->facility->name }} <span class="badge bg-secondary-subtle text-dark border">{{ $report->facility->facility_code }}</span>
                            @else
                                <span class="text-muted fst-italic">General Classroom Facility</span>
                            @endif
                        </div>
                    </div>
                    @if($report->location_details)
                        <div class="col-12">
                            <div class="text-muted small text-uppercase fw-semibold">Specific Spot in Room</div>
                            <div class="small text-dark">{{ $report->location_details }}</div>
                        </div>
                    @endif
                </div>

                <!-- Attached Photo Evidence -->
                @if($report->photo_path)
                    <div class="mb-3">
                        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-camera me-1"></i>Uploaded Photo Evidence</h6>
                        <div class="border rounded p-2 text-center bg-light">
                            <img src="{{ asset('storage/' . $report->photo_path) }}" alt="Damage Photo" class="img-fluid rounded shadow-sm" style="max-height: 400px; object-fit: contain;">
                        </div>
                    </div>
                @else
                    <div class="p-3 border rounded text-muted small text-center bg-light mb-3">
                        <i class="bi bi-image text-secondary me-1"></i> No photograph was uploaded with this report.
                    </div>
                @endif

                <!-- Admin Notes / Rejection Reason if any -->
                @if($report->admin_notes)
                    <div class="p-3 rounded border border-info-subtle bg-info-subtle mb-3">
                        <strong class="text-dark small d-block mb-1"><i class="bi bi-chat-left-text me-1"></i>Administrator Notes:</strong>
                        <p class="small mb-0 text-dark">{{ $report->admin_notes }}</p>
                    </div>
                @endif

                @if($report->rejection_reason)
                    <div class="p-3 rounded border border-danger-subtle bg-danger-subtle">
                        <strong class="text-danger small d-block mb-1"><i class="bi bi-x-circle me-1"></i>Rejection Reason:</strong>
                        <p class="small mb-0 text-danger">{{ $report->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Repair Record (If Work Finished) -->
        @if($report->maintenanceTask && $report->maintenanceTask->repairRecord)
            @php $record = $report->maintenanceTask->repairRecord; @endphp
            <div class="card shadow-sm border-0 border-top border-success border-4 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Repair Documentation & Costs</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        {{ ucfirst(str_replace('_', ' ', $record->verification_status)) }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold small text-muted text-uppercase">Inspection Findings</h6>
                            <p class="small text-dark mb-0">{{ $record->inspection_findings }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold small text-muted text-uppercase">Repair Actions Performed</h6>
                            <p class="small text-dark mb-0">{{ $record->repair_actions }}</p>
                        </div>
                    </div>

                    <!-- Before & After Photos -->
                    @if($record->before_photo_path || $record->after_photo_path)
                        <div class="row g-3 mb-4">
                            @if($record->before_photo_path)
                                <div class="col-6 text-center">
                                    <div class="small fw-bold text-muted mb-1">Before Repair</div>
                                    <img src="{{ asset('storage/' . $record->before_photo_path) }}" alt="Before" class="img-fluid rounded border shadow-sm" style="max-height: 180px;">
                                </div>
                            @endif
                            @if($record->after_photo_path)
                                <div class="col-6 text-center">
                                    <div class="small fw-bold text-muted mb-1">After Repair</div>
                                    <img src="{{ asset('storage/' . $record->after_photo_path) }}" alt="After" class="img-fluid rounded border shadow-sm" style="max-height: 180px;">
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Cost Breakdown Table (Calculated with Encapsulated RepairCost) -->
                    <h6 class="fw-bold small text-muted text-uppercase mb-2">Cost & Materials Breakdown</h6>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Material / Item Name</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Unit Cost (₱)</th>
                                    <th class="text-end">Subtotal (₱)</th>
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
                                        <td colspan="4" class="text-center text-muted small">No specific spare materials billed.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-group-divider">
                                <tr>
                                    <th colspan="3" class="text-end">Total Materials Cost:</th>
                                    <th class="text-end">₱{{ number_format($record->total_material_cost, 2) }}</th>
                                </tr>
                                <tr>
                                    <th colspan="3" class="text-end">Technician Labor Cost:</th>
                                    <th class="text-end">₱{{ number_format($record->total_labor_cost, 2) }}</th>
                                </tr>
                                <tr class="table-primary fs-6">
                                    <th colspan="3" class="text-end fw-bold">Grand Total Repair Expense:</th>
                                    <th class="text-end fw-bold">₱{{ number_format($record->total_cost, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar Info & Status Timeline -->
    <div class="col-12 col-lg-4">
        <!-- Maintenance Assignment Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <span class="fw-bold"><i class="bi bi-person-gear me-2 text-primary"></i>Maintenance Assignment</span>
            </div>
            <div class="card-body p-3">
                @if($report->maintenanceTask)
                    @php $task = $report->maintenanceTask; @endphp
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px;">
                            {{ strtoupper(substr($task->assignedTechnician->name ?? 'T', 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold text-dark">{{ $task->assignedTechnician->name ?? 'Assigned Tech' }}</div>
                            <div class="small text-muted">{{ $task->assignedTechnician->department ?? 'Maintenance Division' }}</div>
                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $task->assignedTechnician->phone ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <div class="p-2 bg-light rounded small border mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Task Status:</span>
                            <span class="badge bg-{{ $task->getStatusBadgeClass() }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Target Deadline:</span>
                            <span class="fw-semibold">{{ $task->expected_completion_date ? $task->expected_completion_date->format('M d, Y') : 'N/A' }}</span>
                        </div>
                        @if($task->instructions)
                            <div class="mt-2 pt-2 border-top">
                                <span class="text-muted d-block">Work Instructions:</span>
                                <em>"{{ $task->instructions }}"</em>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('maintenance.tasks.show', $task->id) }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-arrow-right-circle me-1"></i> Open Task Workspace
                    </a>
                @else
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-person-x fs-2 d-block mb-1"></i>
                        No technician assigned yet.
                        @if(auth()->user()->canManageFacilities())
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignModal">
                                    <i class="bi bi-person-plus me-1"></i> Assign Technician
                                </button>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Status History Timeline -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <span class="fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Audit Trail & Timeline</span>
            </div>
            <div class="card-body p-3">
                <div class="timeline ps-2" style="border-left: 2px solid #e2e8f0;">
                    @forelse($report->statusHistories as $history)
                        <div class="position-relative mb-3 ps-3">
                            <div class="position-absolute" style="left: -21px; top: 0px;">
                                <div class="bg-primary rounded-circle border border-white" style="width: 10px; height: 10px;"></div>
                            </div>
                            <div class="small fw-bold text-dark">{{ ucfirst(str_replace('_', ' ', $history->new_status)) }}</div>
                            <div class="small text-muted" style="font-size: 0.75rem;">
                                {{ $history->created_at->format('M d, Y h:i A') }} &bull; by {{ $history->user->name ?? 'System' }}
                            </div>
                            @if($history->remarks)
                                <div class="small text-secondary mt-1 bg-light p-2 rounded">{{ $history->remarks }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted small">No history logged yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Review & Prioritize (For Administrators) -->
@if(auth()->user()->canManageFacilities())
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('reports.review', $report->id) }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="reviewModalLabel">Review Damage Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="priority" class="form-label small fw-semibold">Set Urgency Priority</label>
                        <select class="form-select" id="priority" name="priority" required>
                            <option value="low" {{ $report->priority == 'low' ? 'selected' : '' }}>Low (Routine maintenance)</option>
                            <option value="medium" {{ $report->priority == 'medium' ? 'selected' : '' }}>Medium (Standard repair)</option>
                            <option value="high" {{ $report->priority == 'high' ? 'selected' : '' }}>High (Affects ongoing classes)</option>
                            <option value="critical" {{ $report->priority == 'critical' ? 'selected' : '' }}>Critical (Urgent safety issue)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_notes" class="form-label small fw-semibold">Administrative Instructions / Notes</label>
                        <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3" placeholder="Add specific guidance or approval remarks...">{{ $report->admin_notes }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Approval Decision</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="decision" id="decApprove" value="approve" checked onchange="toggleRejection(false)">
                            <label class="form-check-label text-success fw-bold" for="decApprove">Approve Report</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="decision" id="decReject" value="reject" onchange="toggleRejection(true)">
                            <label class="form-check-label text-danger fw-bold" for="decReject">Reject Report</label>
                        </div>
                    </div>

                    <div class="mb-3 d-none" id="rejectionReasonBlock">
                        <label for="rejection_reason" class="form-label small fw-semibold text-danger">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="2" placeholder="Explain why report was rejected (duplicate, normal wear, student prank)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Save Decision</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Assign Technician (For Administrators) -->
    <div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('reports.assign', $report->id) }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="assignModalLabel">Assign Maintenance Technician</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="assigned_to" class="form-label small fw-semibold">Select Technician <span class="text-danger">*</span></label>
                        <select class="form-select" id="assigned_to" name="assigned_to" required>
                            <option value="" disabled selected>-- Choose Personnel --</option>
                            @foreach($technicians as $tech)
                                <option value="{{ $tech->id }}">
                                    {{ $tech->name }} ({{ $tech->department ?? 'Maintenance' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="assign_priority" class="form-label small fw-semibold">Task Priority</label>
                        <select class="form-select" id="assign_priority" name="priority" required>
                            <option value="low" {{ $report->priority == 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $report->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $report->priority == 'high' ? 'selected' : '' }}>High</option>
                            <option value="critical" {{ $report->priority == 'critical' ? 'selected' : '' }}>Critical</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="expected_completion_date" class="form-label small fw-semibold">Expected Completion Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="expected_completion_date" name="expected_completion_date" value="{{ now()->addDays(2)->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="instructions" class="form-label small fw-semibold">Special Instructions for Technician</label>
                        <textarea class="form-control" id="instructions" name="instructions" rows="3" placeholder="e.g. Please bring voltage tester and test breaker panel before opening unit..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold">
                        <i class="bi bi-send-check me-1"></i> Dispatch Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
    function toggleRejection(isReject) {
        const block = document.getElementById('rejectionReasonBlock');
        const reasonInput = document.getElementById('rejection_reason');
        if (isReject) {
            block.classList.remove('d-none');
            reasonInput.setAttribute('required', 'required');
        } else {
            block.classList.add('d-none');
            reasonInput.removeAttribute('required');
        }
    }
</script>
@endpush
@endsection
