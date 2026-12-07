@extends('layouts.app')

@section('title', 'Configure System Settings')
@section('page_title', 'System Settings & Operational Configurations')
@section('page_subtitle', 'System administrator configuration panel for campus institution details, maintenance turnaround SLA, and broadcast banners.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center gap-2 mb-4 rounded-3">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please check the following configuration errors:</div>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <!-- Section 1: General Institution & Branding -->
            <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded bg-primary-subtle text-primary">
                            <i class="bi bi-building-gear fs-5"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">1. Campus Institution & Portal Identity</h6>
                            <small class="text-muted">Branding headers, institutional identity, and primary contact lines.</small>
                        </div>
                    </div>
                    <span class="badge bg-secondary-subtle text-dark border">General</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="system_name" class="form-label small fw-semibold text-dark">
                                System / Portal Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="system_name" name="system_name" 
                                value="{{ old('system_name', $settings['system_name']->value ?? 'FaciliTrack Campus Maintenance') }}" required>
                            <small class="text-muted">Displayed in navigation bars and report headers.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="institution_name" class="form-label small fw-semibold text-dark">
                                Academic Institution / School Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="institution_name" name="institution_name" 
                                value="{{ old('institution_name', $settings['institution_name']->value ?? 'State College of Science & Technology') }}" required>
                            <small class="text-muted">Official school name printed on export reports.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="support_email" class="form-label small fw-semibold text-dark">
                                Facilities Support Email <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="support_email" name="support_email" 
                                    value="{{ old('support_email', $settings['support_email']->value ?? 'facilities@school.edu') }}" required>
                            </div>
                            <small class="text-muted">Contact email for faculty &amp; student inquiries.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="support_phone" class="form-label small fw-semibold text-dark">
                                Emergency Maintenance Hotline <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-telephone"></i></span>
                                <input type="text" class="form-control" id="support_phone" name="support_phone" 
                                    value="{{ old('support_phone', $settings['support_phone']->value ?? '+63 (02) 8123-4567') }}" required>
                            </div>
                            <small class="text-muted">Urgent helpline for critical facility repairs.</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Maintenance SLA & Dispatch Protocols -->
            <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-stopwatch fs-5"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">2. Maintenance Service Level Agreements (SLA) & Operating Hours</h6>
                            <small class="text-muted">Turnaround expectations and automatic hazard escalation rules.</small>
                        </div>
                    </div>
                    <span class="badge bg-secondary-subtle text-dark border">Operations</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="default_sla_days" class="form-label small fw-semibold text-dark">
                                Default Repair Target Turnaround (Days) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="default_sla_days" name="default_sla_days" min="1" max="30"
                                    value="{{ old('default_sla_days', $settings['default_sla_days']->value ?? '3') }}" required>
                                <span class="input-group-text bg-light text-muted">Business Days</span>
                            </div>
                            <small class="text-muted">Used as the suggested expected completion date when assigning tasks.</small>
                        </div>

                        <div class="col-md-6">
                            <label for="operating_hours" class="form-label small fw-semibold text-dark">
                                Maintenance Operating Schedule <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-clock"></i></span>
                                <input type="text" class="form-control" id="operating_hours" name="operating_hours" 
                                    value="{{ old('operating_hours', $settings['operating_hours']->value ?? 'Monday - Saturday, 7:00 AM - 6:00 PM') }}" required>
                            </div>
                            <small class="text-muted">Published operational hours for physical technician dispatch.</small>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="p-3 rounded-3 border bg-light d-flex align-items-start gap-3">
                                <div class="form-check form-switch fs-5 mt-1">
                                    <input class="form-check-input" type="checkbox" role="switch" id="auto_escalate_hazards" name="auto_escalate_hazards" value="1"
                                        {{ old('auto_escalate_hazards', ($settings['auto_escalate_hazards']->value ?? '1') == '1') ? 'checked' : '' }}>
                                </div>
                                <div>
                                    <label class="form-check-label fw-bold text-dark d-block mb-1" for="auto_escalate_hazards">
                                        🚨 Auto-Escalate Critical Safety Hazard Reports
                                    </label>
                                    <p class="small text-muted mb-0">
                                        When enabled, any report flagged by a student/teacher with hazardous electrical wires, falling fans, gas, or chemical leaks will automatically be locked to <strong>Critical Priority</strong> with immediate notification sent to administrators.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Campus Announcements & Notification Banner -->
            <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded bg-info-subtle text-info">
                            <i class="bi bi-megaphone fs-5"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">3. Campus Maintenance Broadcast Announcement</h6>
                            <small class="text-muted">Global advisory banner visible to students, teachers, and maintenance crew.</small>
                        </div>
                    </div>
                    <span class="badge bg-secondary-subtle text-dark border">Broadcast</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="enable_announcement" name="enable_announcement" value="1"
                                {{ old('enable_announcement', ($settings['enable_announcement']->value ?? '1') == '1') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark" for="enable_announcement">
                                Show Announcement Banner on System Portals
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="announcement_banner" class="form-label small fw-semibold text-dark">Announcement Message Content</label>
                        <textarea class="form-control" id="announcement_banner" name="announcement_banner" rows="3" 
                            placeholder="Enter campus maintenance advisory or notice...">{{ old('announcement_banner', $settings['announcement_banner']->value ?? '') }}</textarea>
                        <small class="text-muted">Keep this concise to provide clear guidance to reporters and maintenance staff.</small>
                    </div>
                </div>
            </div>

            <!-- Form Action Footer -->
            <div class="d-flex align-items-center justify-content-between p-3 bg-white border rounded-3 shadow-sm mb-5">
                <div class="text-muted small">
                    <i class="bi bi-shield-check text-success me-1"></i> Changes will take effect immediately and will be logged in the immutable audit trail.
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 fw-semibold shadow-sm">
                    <i class="bi bi-check-lg fs-5"></i>
                    <span>Save System Configurations</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
