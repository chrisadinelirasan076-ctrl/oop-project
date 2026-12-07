@extends('layouts.app')

@section('title', 'Register Equipment')
@section('page_title', 'Register Classroom Facility Equipment')
@section('page_subtitle', 'Record asset details, warranty/serial numbers, operating condition, and initial replacement cost.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-9">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.facilities.store') }}">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="classroom_id" class="form-label small fw-semibold">Classroom Location <span class="text-danger">*</span></label>
                            <select class="form-select @error('classroom_id') is-invalid @enderror" id="classroom_id" name="classroom_id" required>
                                <option value="" disabled selected>-- Select Classroom Location --</option>
                                @foreach($buildings as $b)
                                    <optgroup label="{{ $b->name }} ({{ $b->code }})">
                                        @foreach($b->classrooms as $c)
                                            <option value="{{ $c->id }}" {{ old('classroom_id') == $c->id ? 'selected' : '' }}>
                                                Room {{ $c->room_number }} {{ $c->name ? '('.$c->name.')' : '' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('classroom_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="facility_category_id" class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('facility_category_id') is-invalid @enderror" id="facility_category_id" name="facility_category_id" required>
                                <option value="" disabled selected>-- Select Equipment Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('facility_category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('facility_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="facility_code" class="form-label small fw-semibold">Asset Tag / Facility Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('facility_code') is-invalid @enderror" id="facility_code" name="facility_code" value="{{ old('facility_code', 'FAC-' . strtoupper(Str::random(6))) }}" required>
                            @error('facility_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="name" class="form-label small fw-semibold">Equipment Item Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Panasonic Inverter Split AC 2.5HP">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="brand_model" class="form-label small fw-semibold">Brand & Model</label>
                            <input type="text" class="form-control" id="brand_model" name="brand_model" value="{{ old('brand_model') }}" placeholder="e.g. Epson EB-L200F">
                        </div>
                        <div class="col-md-6">
                            <label for="serial_number" class="form-label small fw-semibold">Serial Number</label>
                            <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ old('serial_number') }}" placeholder="e.g. SN-8899231">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="condition" class="form-label small fw-semibold">Current Condition <span class="text-danger">*</span></label>
                            <select class="form-select @error('condition') is-invalid @enderror" id="condition" name="condition" required>
                                <option value="good" selected>Good (Operational)</option>
                                <option value="fair">Fair (Minor Wear)</option>
                                <option value="damaged">Damaged (Faulty)</option>
                                <option value="under_maintenance">Under Maintenance</option>
                                <option value="decommissioned">Decommissioned</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="estimated_cost" class="form-label small fw-semibold">Estimated Replacement Cost (₱) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('estimated_cost') is-invalid @enderror" id="estimated_cost" name="estimated_cost" value="{{ old('estimated_cost', '5000.00') }}" required>
                            <small class="text-muted">Used by Repair vs Replace Decision Engine.</small>
                        </div>
                        <div class="col-md-4">
                            <label for="purchase_date" class="form-label small fw-semibold">Purchase Date</label>
                            <input type="date" class="form-control" id="purchase_date" name="purchase_date" value="{{ old('purchase_date') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label small fw-semibold">Specifications / Technical Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="e.g. Requires quarterly filter cleaning, power fed through breaker 4...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Equipment Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
