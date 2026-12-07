@extends('layouts.app')

@section('title', 'Edit User')
@section('page_title', 'Edit User Account: ' . $user->name)
@section('page_subtitle', 'Update role permissions and account status.')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label small fw-semibold">Assigned Role &amp; Permissions <span class="text-danger">*</span></label>
                            <select class="form-select" id="role" name="role" required onchange="updateRoleInfo(this.value)">
                                <option value="student_teacher" {{ old('role', $user->role) === 'student_teacher' ? 'selected' : '' }}>Student / Teacher</option>
                                <option value="maintenance" {{ old('role', $user->role) === 'maintenance' ? 'selected' : '' }}>Maintenance Personnel</option>
                                <option value="school_admin" {{ old('role', $user->role) === 'school_admin' ? 'selected' : '' }}>School Administrator</option>
                                <option value="system_admin" {{ old('role', $user->role) === 'system_admin' ? 'selected' : '' }}>System Administrator</option>
                            </select>
                        </div>
                    </div>

                    <!-- Role Capability Info Card -->
                    <div class="p-3 mb-3 rounded-3 bg-light border small" id="roleInfoBox">
                        <div class="fw-semibold text-dark mb-1" id="roleTitle">
                            <i class="bi bi-info-circle-fill text-primary me-1"></i> Role Capabilities:
                        </div>
                        <div id="roleDesc" class="text-muted">
                            Loading role permissions...
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="department" class="form-label small fw-semibold">Department / Section</label>
                            <input type="text" class="form-control" id="department" name="department" value="{{ old('department', $user->department) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Contact Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Reset Password (leave empty to keep current password)</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="New password">
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="is_active">Account is Active and Allowed to Log In</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update User</button>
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
