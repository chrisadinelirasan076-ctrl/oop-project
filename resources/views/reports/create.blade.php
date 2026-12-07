@extends('layouts.app')

@section('title', 'Submit Damage Report')
@section('page_title', 'Report Damaged Classroom Facility')
@section('page_subtitle', 'Submit a detailed report regarding malfunctioning or damaged equipment to initiate school maintenance.')

@section('page_actions')
<a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
    <i class="bi bi-arrow-left"></i> Back to Reports
</a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <span class="fw-bold fs-6 text-primary">
                    <i class="bi bi-file-earmark-plus-fill me-2"></i>Damage Report Form
                </span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    Standard Verification Protocol
                </span>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" id="damageReportForm">
                    @csrf

                    <!-- Classroom Location Selection -->
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <h6 class="fw-bold text-dark border-bottom pb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>1. Facility Location
                            </h6>
                        </div>

                        <!-- Building Selector -->
                        <div class="col-md-6">
                            <label for="building_id" class="form-label small fw-semibold">School Building <span class="text-danger">*</span></label>
                            <select class="form-select @error('classroom_id') is-invalid @enderror" id="building_id" required>
                                <option value="" disabled selected>-- Select School Building --</option>
                                @foreach($buildings as $b)
                                    <option value="{{ $b->id }}" data-classrooms="{{ json_encode($b->classrooms) }}">
                                        {{ $b->name }} ({{ $b->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Classroom Selector (Populated dynamically) -->
                        <div class="col-md-6">
                            <label for="classroom_id" class="form-label small fw-semibold">Classroom / Room Number <span class="text-danger">*</span></label>
                            <select class="form-select @error('classroom_id') is-invalid @enderror" id="classroom_id" name="classroom_id" required disabled>
                                <option value="" disabled selected>-- First Select a Building --</option>
                            </select>
                            @error('classroom_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Specific Spot in Room -->
                        <div class="col-12">
                            <label for="location_details" class="form-label small fw-semibold">Specific Location Inside Classroom</label>
                            <input type="text" class="form-control @error('location_details') is-invalid @enderror" id="location_details" name="location_details" value="{{ old('location_details') }}" placeholder="e.g. Front row ceiling, Teacher table left side, Main entry door latch">
                            @error('location_details')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Facility & Equipment Details -->
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <h6 class="fw-bold text-dark border-bottom pb-2">
                                <i class="bi bi-tools text-primary me-1"></i>2. Damaged Equipment & Category
                            </h6>
                        </div>

                        <!-- Facility Category -->
                        <div class="col-md-6">
                            <label for="facility_category_id" class="form-label small fw-semibold">Facility Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('facility_category_id') is-invalid @enderror" id="facility_category_id" name="facility_category_id" required>
                                <option value="" disabled selected>-- Select Equipment Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('facility_category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('facility_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Specific Registered Equipment (Optional) -->
                        <div class="col-md-6">
                            <label for="facility_id" class="form-label small fw-semibold">Specific Equipment Record (Optional)</label>
                            <select class="form-select @error('facility_id') is-invalid @enderror" id="facility_id" name="facility_id">
                                <option value="">-- General Classroom Facility (Not Barcoded) --</option>
                            </select>
                            <small class="text-muted d-block mt-1">If this is an asset with a barcode/tag, select it here to track recurring repairs.</small>
                            @error('facility_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Damage Type / Title -->
                        <div class="col-12">
                            <label for="damage_type" class="form-label small fw-semibold">Damage Type / Issue Summary <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('damage_type') is-invalid @enderror" id="damage_type" name="damage_type" value="{{ old('damage_type') }}" required placeholder="e.g. Ceiling Fan Rattling Violently, Projector Not Powering On, Broken Door Lock">
                            @error('damage_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Detailed Description -->
                        <div class="col-12">
                            <label for="description" class="form-label small fw-semibold">Detailed Description of Problem <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required placeholder="Describe what occurred, how the damage affects students/teachers, and any visible symptoms (sparks, strange noise, water leak, smoke)...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Photo Upload with Live Preview -->
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <h6 class="fw-bold text-dark border-bottom pb-2">
                                <i class="bi bi-camera-fill text-info me-1"></i>3. Photo Evidence
                            </h6>
                        </div>

                        <div class="col-md-8">
                            <label for="photo" class="form-label small fw-semibold">Upload Photo of Damaged Facility</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <small class="text-muted d-block mt-1">Allowed formats: JPG, PNG, WEBP. Maximum file size: 5MB.</small>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Live Preview Box -->
                        <div class="col-md-4 text-center">
                            <div class="border rounded p-2 bg-light d-flex flex-column align-items-center justify-content-center" style="min-height: 140px;">
                                <img id="photoPreview" src="" alt="Preview" class="img-fluid rounded d-none" style="max-height: 130px; object-fit: contain;">
                                <div id="previewPlaceholder" class="text-muted small">
                                    <i class="bi bi-image fs-1 d-block mb-1 text-secondary"></i>
                                    <span>Photo preview appears here</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Critical Safety Hazard Toggle -->
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <div class="p-3 border rounded border-warning bg-warning-subtle">
                                <div class="form-check form-switch mb-1">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_safety_hazard" name="is_safety_hazard" value="1" {{ old('is_safety_hazard') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold text-dark" for="is_safety_hazard">
                                        🚨 Flag as Critical Safety Hazard
                                    </label>
                                </div>
                                <p class="small text-muted mb-0">
                                    Check this box if the damage involves exposed electrical wires, sparks, falling hazards (loose fans), heavy glass shards, or gas/chemical leaks. This automatically escalates the report to <strong>CRITICAL PRIORITY</strong> with a 4-hour SLA response time.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 shadow-sm fw-semibold">
                            <i class="bi bi-send-fill me-1"></i> Submit Damage Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buildingSelect = document.getElementById('building_id');
        const classroomSelect = document.getElementById('classroom_id');
        const facilitySelect = document.getElementById('facility_id');
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photoPreview');
        const previewPlaceholder = document.getElementById('previewPlaceholder');

        // Dynamic classroom loading when building changes
        buildingSelect.addEventListener('change', function () {
            const selectedOption = buildingSelect.options[buildingSelect.selectedIndex];
            const classrooms = JSON.parse(selectedOption.getAttribute('data-classrooms') || '[]');

            classroomSelect.innerHTML = '<option value="" disabled selected>-- Select Classroom --</option>';
            classrooms.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = `Room ${c.room_number}` + (c.name ? ` (${c.name})` : '');
                classroomSelect.appendChild(opt);
            });

            classroomSelect.disabled = false;
            facilitySelect.innerHTML = '<option value="">-- General Classroom Facility (Not Barcoded) --</option>';
        });

        // Dynamic equipment lookup when classroom changes
        classroomSelect.addEventListener('change', function () {
            const classroomId = classroomSelect.value;
            if (!classroomId) return;

            fetch(`/api/classrooms/${classroomId}/facilities`)
                .then(res => res.json())
                .then(facilities => {
                    facilitySelect.innerHTML = '<option value="">-- General Classroom Facility (Not Barcoded) --</option>';
                    facilities.forEach(f => {
                        const opt = document.createElement('option');
                        opt.value = f.id;
                        opt.textContent = `${f.name} [Code: ${f.facility_code}]`;
                        facilitySelect.appendChild(opt);
                    });
                })
                .catch(err => console.error('Error fetching facilities:', err));
        });

        // Live Photo Preview
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    photoPreview.src = e.target.result;
                    photoPreview.classList.remove('d-none');
                    previewPlaceholder.classList.add('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                photoPreview.classList.add('d-none');
                previewPlaceholder.classList.remove('d-none');
            }
        });
    });
</script>
@endpush
