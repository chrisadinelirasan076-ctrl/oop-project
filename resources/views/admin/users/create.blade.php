@extends('layouts.app')

@section('title', 'Add User Account')
@section('page_title', 'Create User Account')
@section('page_subtitle', 'Provision accounts for students, faculty, maintenance technicians, or school administrators.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Maria Santos">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required placeholder="user@school.edu">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label small fw-semibold">Assigned Role &amp; Permissions <span class="text-danger">*</span></label>
                            <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required onchange="updateRoleInfo(this.value)">
                                <option value="student_teacher" {{ old('role') == 'student_teacher' ? 'selected' : '' }}>Student / Teacher</option>
                                <option value="maintenance" {{ old('role') == 'maintenance' ? 'selected' : '' }}>Maintenance Personnel</option>
                                <option value="school_admin" {{ old('role') == 'school_admin' ? 'selected' : '' }}>School Administrator</option>
                                <option value="system_admin" {{ old('role') == 'system_admin' ? 'selected' : '' }}>System Administrator</option>
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Role Capability Info Card -->
                    <div class="p-3 mb-3 rounded-3 bg-light border small" id="roleInfoBox">
                        <div class="fw-semibold text-dark mb-1" id="roleTitle">
                            <i class="bi bi-info-circle-fill text-primary me-1"></i> Role Capabilities:
                        </div>
                        <div id="roleDesc" class="text-muted">
                            Can submit damage reports with photos, select building/classroom/category/damage type, describe problem &amp; location, view own reports &amp; status, receive notifications, and view repair history.
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="department" class="form-label small fw-semibold">Department / Section</label>
                            <input type="text" class="form-control" id="department" name="department" value="{{ old('department') }}" placeholder="e.g. Electrical Division">
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Contact Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+63 9...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Temporary Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="Minimum 8 characters">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label small fw-semibold" for="is_active">Account is Active and Allowed to Log In</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roleDescriptions = {
        'student_teacher': 'Can submit classroom facility damage reports, upload damage photos, select building/classroom/category/damage type, describe the problem & location, track their own reports & status, receive notifications, and view repair history.',
        'maintenance': 'Can view assigned maintenance tasks, view reported damage, photos, classroom location, and priority; update task status to Assigned, In Progress, On Hold, or Completed; record spare materials and repair costs; and upload before-and-after repair photos.',
        'school_admin': 'Can view and manage all damage reports, assign maintenance personnel to repair tasks, set expected completion dates, monitor repair progress, verify expenses, and approve or reject reports with recorded reasons.',
        'system_admin': 'Full administrative control: Manage user accounts and roles, manage buildings, classrooms, facility categories, and equipment records, configure global system settings, review activity logs, and manage account statuses.'
    };

    function updateRoleInfo(role) {
        const desc = roleDescriptions[role] || '';
        document.getElementById('roleDesc').innerText = desc;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        if (roleSelect) {
            updateRoleInfo(roleSelect.value);
        }
    });
</script>
@endpush
