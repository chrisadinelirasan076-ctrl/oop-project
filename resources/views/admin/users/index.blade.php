@extends('layouts.app')

@section('title', 'User Accounts & Roles')
@section('page_title', 'User Accounts & Access Permissions Management')
@section('page_subtitle', 'System administrator console for provisioning accounts, assigning roles, managing access permissions, and controlling account statuses.')

@section('page_actions')
<div class="d-flex gap-2">
    <button type="button" class="btn btn-outline-secondary d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#permissionsMatrixModal">
        <i class="bi bi-shield-check"></i> Role Permissions Matrix
    </button>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-flex align-items-center gap-1 shadow-sm">
        <i class="bi bi-person-plus-fill"></i> Provision New User
    </a>
</div>
@endsection

@section('content')
<!-- Role Permissions Overview Modal -->
<div class="modal fade" id="permissionsMatrixModal" tabindex="-1" aria-labelledby="permissionsMatrixLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title fw-bold text-dark" id="permissionsMatrixLabel">
                    <i class="bi bi-shield-lock-fill text-primary me-2"></i>System Access Permissions & Role Matrix
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <!-- System Administrator -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">System Administrator</span>
                            </div>
                            <ul class="small text-muted mb-0 ps-3" style="line-height: 1.6;">
                                <li>Self-registers via system admin registration.</li>
                                <li>Manage user accounts and assign roles.</li>
                                <li>Manage buildings, classrooms, facility categories, and equipment records.</li>
                                <li>Configure global system settings & SLAs.</li>
                                <li>Review immutable activity audit logs.</li>
                                <li>Manage access permissions and account statuses.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- School Administrator -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">School Administrator</span>
                            </div>
                            <ul class="small text-muted mb-0 ps-3" style="line-height: 1.6;">
                                <li>Provisioned by System Administrator.</li>
                                <li>View and manage all classroom damage reports.</li>
                                <li>Assign maintenance personnel to repair tasks.</li>
                                <li>Set expected completion dates.</li>
                                <li>Monitor repair progress & verify expenses.</li>
                                <li>Approve or reject reports with recorded reasons.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Maintenance Personnel -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Maintenance Personnel</span>
                            </div>
                            <ul class="small text-muted mb-0 ps-3" style="line-height: 1.6;">
                                <li>Provisioned by System Administrator.</li>
                                <li>View assigned maintenance tasks.</li>
                                <li>View reported damage, photos, classroom location, and priority.</li>
                                <li>Update task status: <em>Assigned</em>, <em>In Progress</em>, <em>On Hold</em>, <em>Completed</em>.</li>
                                <li>Record materials used and repair costs.</li>
                                <li>Upload before-and-after repair photos.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Student / Teacher -->
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Student / Teacher</span>
                            </div>
                            <ul class="small text-muted mb-0 ps-3" style="line-height: 1.6;">
                                <li>Provisioned by System Administrator.</li>
                                <li>Submit classroom facility damage reports.</li>
                                <li>Upload photos of damaged facilities.</li>
                                <li>Select building, classroom, category, and damage type.</li>
                                <li>Describe the problem and its location details.</li>
                                <li>View own submitted reports & track current status.</li>
                                <li>Receive notifications when reports are updated.</li>
                                <li>View repair history and resolution photos.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card mb-4 border-0 shadow-sm p-3">
    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" class="form-control form-control-sm" name="search" value="{{ request('search') }}" placeholder="Search name, email, department...">
        </div>
        <div class="col-md-4">
            <select class="form-select form-select-sm" name="role">
                <option value="">All Roles</option>
                <option value="system_admin" {{ request('role') == 'system_admin' ? 'selected' : '' }}>System Administrator</option>
                <option value="school_admin" {{ request('role') == 'school_admin' ? 'selected' : '' }}>School Administrator</option>
                <option value="maintenance" {{ request('role') == 'maintenance' ? 'selected' : '' }}>Maintenance Personnel</option>
                <option value="student_teacher" {{ request('role') == 'student_teacher' ? 'selected' : '' }}>Student / Teacher</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bi bi-funnel-fill"></i> Filter</button>
            @if(request()->anyFilled(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Email Address</th>
                        <th>Assigned Role</th>
                        <th>Department / Unit</th>
                        <th>Contact Phone</th>
                        <th>Account Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $u->name }}</div>
                                @if($u->id === auth()->id())
                                    <span class="badge bg-light text-muted border" style="font-size: 0.68rem;">You (Current Session)</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $u->email }}</td>
                            <td>
                                <span class="badge 
                                    @if($u->isSystemAdmin()) bg-danger-subtle text-danger border border-danger-subtle
                                    @elseif($u->isSchoolAdmin()) bg-primary-subtle text-primary border border-primary-subtle
                                    @elseif($u->isMaintenance()) bg-warning-subtle text-warning-emphasis border border-warning-subtle
                                    @else bg-success-subtle text-success border border-success-subtle @endif
                                    px-2 py-1">
                                    {{ ucwords(str_replace('_', ' ', $u->role)) }}
                                </span>
                            </td>
                            <td class="small">{{ $u->department ?? 'N/A' }}</td>
                            <td class="small">{{ $u->phone ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $u->is_active ? 'success' : 'secondary' }}-subtle text-{{ $u->is_active ? 'success' : 'secondary' }} border">
                                    <i class="bi bi-{{ $u->is_active ? 'check-circle' : 'dash-circle' }} me-1"></i>
                                    {{ $u->is_active ? 'Active' : 'Deactivated' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <!-- Toggle Active Status -->
                                    <form method="POST" action="{{ route('admin.users.toggle', $u->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-{{ $u->is_active ? 'warning text-dark' : 'success' }}" 
                                            title="{{ $u->is_active ? 'Deactivate Account' : 'Activate Account' }}"
                                            @if($u->id === auth()->id()) disabled @endif>
                                            <i class="bi bi-power"></i>
                                        </button>
                                    </form>

                                    <!-- Edit User -->
                                    <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-outline-secondary" title="Edit Account">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Delete User -->
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete user {{ $u->name }}? If they have linked reports or tasks, their account will be deactivated instead.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete Account">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No user accounts found matching query.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white py-3 border-top">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
