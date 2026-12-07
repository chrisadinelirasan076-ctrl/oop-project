@extends('layouts.app')

@section('title', 'Verify Repair - Task #' . $task->id)
@section('page_title', 'Verify Completed Repair Work')
@section('page_subtitle', 'Audit technician findings, inspect replacement materials, and authorize maintenance expense sign-off.')

@section('page_actions')
<a href="{{ route('admin.repairs.index') }}" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Back to Repairs
</a>
@endsection

@section('content')
@php $record = $task->repairRecord; @endphp

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <!-- Repair Documentation Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-file-earmark-check text-primary me-2"></i>Task #{{ $task->id }} Repair Documentation</span>
                <span class="badge bg-{{ $record->verification_status === 'verified' ? 'success' : 'warning' }} px-3 py-1">
                    {{ ucfirst(str_replace('_', ' ', $record->verification_status)) }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="p-3 bg-light rounded border mb-4">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <span class="text-muted small text-uppercase">Classroom Location</span>
                            <div class="fw-bold text-dark">{{ $task->damageReport->classroom->full_location }}</div>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted small text-uppercase">Facility Item</span>
                            <div class="fw-bold text-dark">{{ $task->damageReport->facility->name ?? $task->damageReport->category->name }}</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <h6 class="small fw-bold text-muted text-uppercase">Technician Findings</h6>
                        <div class="p-3 rounded bg-light border small text-dark">{{ $record->inspection_findings }}</div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="small fw-bold text-muted text-uppercase">Repair Actions Conducted</h6>
                        <div class="p-3 rounded bg-light border small text-dark">{{ $record->repair_actions }}</div>
                    </div>
                </div>

                <!-- Photos -->
                @if($record->before_photo_path || $record->after_photo_path)
                    <h6 class="small fw-bold text-muted text-uppercase mb-2">Photographic Evidence</h6>
                    <div class="row g-3 mb-4">
                        @if($record->before_photo_path)
                            <div class="col-6 text-center">
                                <div class="small fw-bold text-muted mb-1">Before Repair</div>
                                <img src="{{ asset('storage/' . $record->before_photo_path) }}" alt="Before" class="img-fluid rounded border shadow-sm" style="max-height: 220px;">
                            </div>
                        @endif
                        @if($record->after_photo_path)
                            <div class="col-6 text-center">
                                <div class="small fw-bold text-muted mb-1">After Repair</div>
                                <img src="{{ asset('storage/' . $record->after_photo_path) }}" alt="After" class="img-fluid rounded border shadow-sm" style="max-height: 220px;">
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Billed Materials Breakdown -->
                <h6 class="small fw-bold text-muted text-uppercase mb-2">Materials & Expenses Billed</h6>
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Item / Spare Part Name</th>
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
                                    <td colspan="4" class="text-center text-muted small">No specific spare materials billed.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total Materials:</th>
                                <th class="text-end">₱{{ number_format($record->total_material_cost, 2) }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Labor Expense:</th>
                                <th class="text-end">₱{{ number_format($record->total_labor_cost, 2) }}</th>
                            </tr>
                            <tr class="table-success fs-6">
                                <th colspan="3" class="text-end fw-bold">Total Expense Sign-off:</th>
                                <th class="text-end fw-bold">₱{{ number_format($record->total_cost, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Verification Action Form -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm border-0 border-top border-primary border-4">
            <div class="card-header bg-white py-3 border-bottom">
                <span class="fw-bold"><i class="bi bi-stamp me-2 text-primary"></i>Administrator Verification</span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.repairs.verify', $task->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Verification Decision <span class="text-danger">*</span></label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="decision" id="decVerify" value="verify" checked onchange="toggleRevisionNotes(false)">
                            <label class="form-check-label fw-bold text-success" for="decVerify">
                                <i class="bi bi-check2-circle me-1"></i> Verify & Close Repair
                            </label>
                            <small class="text-muted d-block ps-4">Approves the repair quality and confirms expenses.</small>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="decision" id="decRevise" value="request_revision" onchange="toggleRevisionNotes(true)">
                            <label class="form-check-label fw-bold text-warning-emphasis" for="decRevise">
                                <i class="bi bi-arrow-repeat me-1"></i> Request Revision / Further Work
                            </label>
                            <small class="text-muted d-block ps-4">Re-opens task back to In-Progress status for technician adjustments.</small>
                        </div>
                    </div>

                    <!-- Facility Condition upon Verification -->
                    <div class="mb-3" id="facilityConditionBlock">
                        <label for="facility_condition" class="form-label small fw-semibold">Updated Equipment Condition</label>
                        <select class="form-select" id="facility_condition" name="facility_condition">
                            <option value="good" selected>Good (Fully Operational)</option>
                            <option value="fair">Fair (Functional with Minor Wear)</option>
                            <option value="damaged">Damaged (Requires Secondary Part)</option>
                            <option value="under_maintenance">Under Ongoing Maintenance</option>
                            <option value="decommissioned">Decommissioned (Condemned / Replace)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="verification_notes" class="form-label small fw-semibold">Verification Remarks / Revision Notes</label>
                        <textarea class="form-control" id="verification_notes" name="verification_notes" rows="3" placeholder="Enter remarks or required revision steps..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                        <i class="bi bi-check2-all me-1"></i> Submit Verification
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleRevisionNotes(isRevision) {
        const conditionBlock = document.getElementById('facilityConditionBlock');
        const notesInput = document.getElementById('verification_notes');
        if (isRevision) {
            conditionBlock.classList.add('d-none');
            notesInput.setAttribute('required', 'required');
            notesInput.placeholder = "Required: Specify what revisions are needed...";
        } else {
            conditionBlock.classList.remove('d-none');
            notesInput.removeAttribute('required');
            notesInput.placeholder = "Enter optional approval remarks...";
        }
    }
</script>
@endpush
@endsection
