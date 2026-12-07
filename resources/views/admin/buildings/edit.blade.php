@extends('layouts.app')

@section('title', 'Edit Building')
@section('page_title', 'Edit Building: ' . $building->name)
@section('page_subtitle', 'Update building codes and floor capacity.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.buildings.update', $building->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Building Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $building->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="code" class="form-label small fw-semibold">Building Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $building->code) }}" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="number_of_floors" class="form-label small fw-semibold">Number of Floors <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="50" class="form-control @error('number_of_floors') is-invalid @enderror" id="number_of_floors" name="number_of_floors" value="{{ old('number_of_floors', $building->number_of_floors) }}" required>
                            @error('number_of_floors') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $building->description) }}</textarea>
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $building->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="is_active">Building is Active</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.buildings.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Building</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
