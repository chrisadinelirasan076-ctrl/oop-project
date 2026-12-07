@extends('layouts.app')

@section('title', 'Add Facility Category')
@section('page_title', 'Register New Facility Category')
@section('page_subtitle', 'Define equipment classifications and visual icons.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Air Conditioning & Fans">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="code" class="form-label small fw-semibold">Category Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" required placeholder="e.g. HVAC">
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="icon" class="form-label small fw-semibold">Bootstrap Icon Class</label>
                            <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', 'bi-tools') }}" placeholder="e.g. bi-wind, bi-lightning">
                            <small class="text-muted">Use any <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a> class.</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label small fw-semibold">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Category overview...">{{ old('description') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
