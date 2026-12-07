@extends('layouts.app')

@section('title', 'Edit Report ' . $report->report_number)
@section('page_title', 'Edit Damage Report: ' . $report->report_number)
@section('page_subtitle', 'Update details for your submitted classroom facility report.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-9">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('reports.update', $report->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="classroom_id" value="{{ $report->classroom_id }}">
                    <input type="hidden" name="facility_category_id" value="{{ $report->facility_category_id }}">

                    <div class="mb-3 p-3 bg-light rounded border">
                        <div class="small fw-bold text-muted text-uppercase">Location & Category</div>
                        <div class="fw-bold">{{ $report->classroom->full_location }}</div>
                        <div class="small text-muted">{{ $report->category->name }} &bull; {{ $report->facility ? $report->facility->name : 'General Facility' }}</div>
                    </div>

                    <div class="mb-3">
                        <label for="damage_type" class="form-label small fw-semibold">Damage Type / Title</label>
                        <input type="text" class="form-control" id="damage_type" name="damage_type" value="{{ old('damage_type', $report->damage_type) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="location_details" class="form-label small fw-semibold">Location Details Inside Classroom</label>
                        <input type="text" class="form-control" id="location_details" name="location_details" value="{{ old('location_details', $report->location_details) }}">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Description of Problem</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $report->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label small fw-semibold">Replace Photo Evidence (Optional)</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        @if($report->photo_path)
                            <div class="small text-muted mt-1">Current photo: <a href="{{ asset('storage/' . $report->photo_path) }}" target="_blank">View image</a></div>
                        @endif
                    </div>

                    <div class="mb-4 form-check form-switch p-3 border rounded bg-warning-subtle border-warning">
                        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="is_safety_hazard" name="is_safety_hazard" value="1" {{ old('is_safety_hazard', $report->is_safety_hazard) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold text-dark" for="is_safety_hazard">
                            🚨 Critical Safety Hazard
                        </label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('reports.show', $report->id) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
