@extends('layouts.app')

@section('title', 'Complete Repair - Task #' . $task->id)
@section('page_title', 'Finalize & Record Maintenance Repair')
@section('page_subtitle', 'Document inspection findings, spare materials used, and labor expenses for Task #' . $task->id)

@section('page_actions')
<a href="{{ route('maintenance.tasks.show', $task->id) }}" class="btn btn-sm btn-outline-secondary">
    <i class="bi bi-arrow-left"></i> Cancel
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <form method="POST" action="{{ route('maintenance.tasks.complete_submit', $task->id) }}" enctype="multipart/form-data" id="repairCompletionForm">
            @csrf

            <!-- Incident Reference Summary -->
            <div class="card shadow-sm border-0 mb-4 bg-light">
                <div class="card-body p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <span class="text-muted small text-uppercase">Task Reference</span>
                            <div class="fw-bold">Task #{{ $task->id }} &bull; {{ $task->damageReport->report_number }}</div>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small text-uppercase">Location</span>
                            <div class="fw-bold">{{ $task->damageReport->classroom->full_location }}</div>
                        </div>
                        <div class="col-md-4">
                            <span class="text-muted small text-uppercase">Reported Issue</span>
                            <div class="fw-semibold text-danger">{{ $task->damageReport->damage_type }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Repair Actions & Findings Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <span class="fw-bold text-primary"><i class="bi bi-journal-check me-2"></i>1. Inspection Findings & Repair Actions</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="inspection_findings" class="form-label small fw-semibold">Inspection Findings <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('inspection_findings') is-invalid @enderror" id="inspection_findings" name="inspection_findings" rows="3" required placeholder="Describe what you discovered upon disassembling or inspecting the damaged equipment...">{{ old('inspection_findings', $task->repairRecord->inspection_findings ?? '') }}</textarea>
                        @error('inspection_findings')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="repair_actions" class="form-label small fw-semibold">Repair Actions Taken <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('repair_actions') is-invalid @enderror" id="repair_actions" name="repair_actions" rows="3" required placeholder="Specify what maintenance steps, adjustments, or parts replacements were conducted to resolve the defect...">{{ old('repair_actions', $task->repairRecord->repair_actions ?? '') }}</textarea>
                        @error('repair_actions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="before_photo" class="form-label small fw-semibold">Before Repair Photo (Optional)</label>
                            <input type="file" class="form-control" id="before_photo" name="before_photo" accept="image/*">
                            <small class="text-muted">Shows the defect prior to maintenance.</small>
                        </div>
                        <div class="col-md-6">
                            <label for="after_photo" class="form-label small fw-semibold">After Repair / Completion Photo (Optional)</label>
                            <input type="file" class="form-control" id="after_photo" name="after_photo" accept="image/*">
                            <small class="text-muted">Shows the restored, functional facility.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Materials & Expense Calculation Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold text-primary"><i class="bi bi-cart-check me-2"></i>2. Spare Materials & Expenses Tracking</span>
                        <div class="text-muted small">Itemized spare parts, materials, and labor calculation.</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addMaterialBtn">
                        <i class="bi bi-plus-lg me-1"></i> Add Material Item
                    </button>
                </div>
                <div class="card-body p-4">
                    <!-- Dynamic Materials Table -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle" id="materialsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40%;">Material / Spare Part Description</th>
                                    <th style="width: 15%;" class="text-center">Quantity</th>
                                    <th style="width: 15%;" class="text-center">Unit</th>
                                    <th style="width: 15%;" class="text-end">Unit Cost (₱)</th>
                                    <th style="width: 15%;" class="text-end">Subtotal (₱)</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody id="materialsBody">
                                <!-- Default empty row or populated if previously entered -->
                                <tr>
                                    <td>
                                        <input type="text" name="materials[0][name]" class="form-control form-control-sm mat-name" placeholder="e.g. 3m PVC Pipe">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0.01" name="materials[0][quantity]" class="form-control form-control-sm text-center mat-qty" value="1.00">
                                    </td>
                                    <td>
                                        <input type="text" name="materials[0][unit]" class="form-control form-control-sm text-center" value="pcs" placeholder="pcs/meters">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" name="materials[0][unit_cost]" class="form-control form-control-sm text-end mat-cost" value="0.00">
                                    </td>
                                    <td class="text-end fw-semibold mat-subtotal">
                                        ₱0.00
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 remove-row-btn" title="Remove Item"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Labor Cost & Totals Row -->
                    <div class="row justify-content-end">
                        <div class="col-12 col-md-6 col-lg-5">
                            <div class="p-3 bg-light rounded border">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small text-muted">Materials Subtotal:</span>
                                    <span class="fw-bold" id="displayMatSubtotal">₱0.00</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="labor_cost" class="small text-muted mb-0">Technician Labor Cost (₱):</label>
                                    <input type="number" step="0.01" min="0" class="form-control form-control-sm text-end fw-semibold" id="labor_cost" name="labor_cost" value="{{ old('labor_cost', '500.00') }}" style="max-width: 140px;" required>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="h6 fw-bold mb-0 text-primary">Total Repair Cost:</span>
                                    <span class="h5 fw-bold text-primary mb-0" id="displayGrandTotal">₱500.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes & Submission -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="completion_notes" class="form-label small fw-semibold">Additional Notes for School Administrator</label>
                        <textarea class="form-control" id="completion_notes" name="completion_notes" rows="2" placeholder="e.g. Recommended routine inspection after 30 days..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('maintenance.tasks.show', $task->id) }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-success px-5 fw-bold shadow-sm">
                            <i class="bi bi-check2-all me-1"></i> Submit Completed Repair for Verification
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const materialsBody = document.getElementById('materialsBody');
        const addMaterialBtn = document.getElementById('addMaterialBtn');
        const laborCostInput = document.getElementById('labor_cost');
        const displayMatSubtotal = document.getElementById('displayMatSubtotal');
        const displayGrandTotal = document.getElementById('displayGrandTotal');

        let rowIndex = 1;

        // Add dynamic row
        addMaterialBtn.addEventListener('click', function () {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <input type="text" name="materials[${rowIndex}][name]" class="form-control form-control-sm mat-name" placeholder="Item name">
                </td>
                <td>
                    <input type="number" step="0.01" min="0.01" name="materials[${rowIndex}][quantity]" class="form-control form-control-sm text-center mat-qty" value="1.00">
                </td>
                <td>
                    <input type="text" name="materials[${rowIndex}][unit]" class="form-control form-control-sm text-center" value="pcs">
                </td>
                <td>
                    <input type="number" step="0.01" min="0" name="materials[${rowIndex}][unit_cost]" class="form-control form-control-sm text-end mat-cost" value="0.00">
                </td>
                <td class="text-end fw-semibold mat-subtotal">
                    ₱0.00
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 remove-row-btn" title="Remove Item"><i class="bi bi-trash"></i></button>
                </td>
            `;
            materialsBody.appendChild(tr);
            rowIndex++;
            recalculateTotals();
        });

        // Remove dynamic row
        materialsBody.addEventListener('click', function (e) {
            if (e.target.closest('.remove-row-btn')) {
                const tr = e.target.closest('tr');
                if (materialsBody.rows.length > 1) {
                    tr.remove();
                } else {
                    tr.querySelector('.mat-name').value = '';
                    tr.querySelector('.mat-qty').value = '1.00';
                    tr.querySelector('.mat-cost').value = '0.00';
                }
                recalculateTotals();
            }
        });

        // Recalculate on any quantity or cost change
        materialsBody.addEventListener('input', function (e) {
            if (e.target.classList.contains('mat-qty') || e.target.classList.contains('mat-cost')) {
                recalculateTotals();
            }
        });

        laborCostInput.addEventListener('input', recalculateTotals);

        function recalculateTotals() {
            let matTotal = 0;
            const rows = materialsBody.querySelectorAll('tr');

            rows.forEach(r => {
                const qty = parseFloat(r.querySelector('.mat-qty').value) || 0;
                const cost = parseFloat(r.querySelector('.mat-cost').value) || 0;
                const sub = Math.round(qty * cost * 100) / 100;
                r.querySelector('.mat-subtotal').textContent = '₱' + sub.toFixed(2);
                matTotal += sub;
            });

            const labor = parseFloat(laborCostInput.value) || 0;
            const grandTotal = Math.round((matTotal + labor) * 100) / 100;

            displayMatSubtotal.textContent = '₱' + matTotal.toFixed(2);
            displayGrandTotal.textContent = '₱' + grandTotal.toFixed(2);
        }

        recalculateTotals();
    });
</script>
@endpush
