@extends('layouts.app')

@section('title', 'Edit Equipment')
@section('page_title', 'Edit Equipment: ' . $facility->name)
@section('page_subtitle', 'Update condition, serial numbers, and maintenance valuation.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-9">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.facilities.update', $facility->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="classroom_id" class="form-label small fw-semibold">Classroom Location <span class="text-danger">*</span></label>
                            <select class="form-select" id="classroom_id" name="classroom_id" required>
                                @foreach($buildings as $b)
                                    <optgroup label="{{ $b->name }} ({{ $b->code }})">
                                        @foreach($b->classrooms as $c)
                                            <option value="{{ $c->id }}" {{ old('classroom_id', $facility->classroom_id) == $c->id ? 'selected' : '' }}>
                                                Room {{ $c->room_number }} {{ $c->name ? '('.$c->name.')' : '' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="facility_category_id" class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="facility_category_id" name="facility_category_id" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('facility_category_id', $facility->facility_category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="facility_code" class="form-label small fw-semibold">Asset Tag Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="facility_code" name="facility_code" value="{{ old('facility_code', $facility->facility_code) }}" required>
                        </div>

                        <div class="col-md-8">
                            <label for="name" class="form-label small fw-semibold">Equipment Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $facility->name) }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="brand_model" class="form-label small fw-semibold">Brand & Model</label>
                            <input type="text" class="form-control" id="brand_model" name="brand_model" value="{{ old('brand_model', $facility->brand_model) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="serial_number" class="form-label small fw-semibold">Serial Number</label>
                            <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ old('serial_number', $facility->serial_number) }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="condition" class="form-label small fw-semibold">Condition <span class="text-danger">*</span></label>
                            <select class="form-select" id="condition" name="condition" required>
                                <option value="good" {{ old('condition', $facility->condition) === 'good' ? 'selected' : '' }}>Good</option>
                                <option value="fair" {{ old('condition', $facility->condition) === 'fair' ? 'selected' : '' }}>Fair</option>
                                <option value="damaged" {{ old('condition', $facility->condition) === 'damaged' ? 'selected' : '' }}>Damaged</option>
                                <option value="under_maintenance" {{ old('condition', $facility->condition) === 'under_maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                <option value="decommissioned" {{ old('condition', $facility->condition) === 'decommissioned' ? 'selected' : '' }}>Decommissioned</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="estimated_cost" class="form-label small fw-semibold">Est. Replacement Cost (₱) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control" id="estimated_cost" name="estimated_cost" value="{{ old('estimated_cost', $facility->estimated_cost) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="purchase_date" class="form-label small fw-semibold">Purchase Date</label>
                            <input type="date" class="form-control" id="purchase_date" name="purchase_date" value="{{ old('purchase_date', $facility->purchase_date ? $facility->purchase_date->format('Y-m-d') : '') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label small fw-semibold">Technical Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes', $facility->notes) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Equipment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
