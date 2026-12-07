@php
    $user = auth()->user();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
@endphp

<div id="sidebar-wrapper" class="d-flex flex-column flex-shrink-0">
    <!-- Brand -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="bi bi-buildings-fill"></i>
        <div>
            <div class="lh-1">FaciliTrack</div>
            <div class="small fw-normal text-muted" style="font-size: 0.72rem;">Facility Damage Monitor</div>
        </div>
    </a>

    <!-- Navigation -->
    <div class="overflow-y-auto flex-grow-1 py-2">
        <ul class="sidebar-nav">
            <!-- Core -->
            <li class="sidebar-heading">Navigation</li>
            <li>
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Damage Reports Section -->
            <li class="sidebar-heading">Damage Reporting</li>
            <li>
                <a href="{{ route('reports.create') }}" class="sidebar-link {{ request()->routeIs('reports.create') ? 'active' : '' }} text-info">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Report Damage</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.index', 'reports.show', 'reports.edit') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-check"></i>
                    <span>{{ $user->isStudentTeacher() ? 'My Submitted Reports' : 'All Damage Reports' }}</span>
                </a>
            </li>

            <!-- Maintenance Section -->
            @if($user->isMaintenance() || $user->canManageFacilities())
                <li class="sidebar-heading">Maintenance Operations</li>
                <li>
                    <a href="{{ route('maintenance.tasks.index') }}" class="sidebar-link {{ request()->routeIs('maintenance.tasks.*') ? 'active' : '' }}">
                        <i class="bi bi-tools"></i>
                        <span>{{ $user->isMaintenance() ? 'My Assigned Tasks' : 'Maintenance Tasks' }}</span>
                    </a>
                </li>
            @endif

            <!-- Administrator Facilities & Oversight -->
            @if($user->canManageFacilities())
                <li class="sidebar-heading">Admin Oversight</li>
                <li>
                    <a href="{{ route('admin.repairs.index') }}" class="sidebar-link {{ request()->routeIs('admin.repairs.*') ? 'active' : '' }}">
                        <i class="bi bi-cash-coin"></i>
                        <span>Repairs & Expenses</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.recurring.index') }}" class="sidebar-link {{ request()->routeIs('admin.recurring.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-repeat"></i>
                        <span>Recurring Damage</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.export') }}" class="sidebar-link {{ request()->routeIs('admin.reports.export') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Export Reports</span>
                    </a>
                </li>

                <li class="sidebar-heading">Facility Registry</li>
                <li>
                    <a href="{{ route('admin.buildings.index') }}" class="sidebar-link {{ request()->routeIs('admin.buildings.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>
                        <span>School Buildings</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.classrooms.index') }}" class="sidebar-link {{ request()->routeIs('admin.classrooms.*') ? 'active' : '' }}">
                        <i class="bi bi-door-closed"></i>
                        <span>Classrooms</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i>
                        <span>Facility Categories</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.facilities.index') }}" class="sidebar-link {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                        <i class="bi bi-cpu"></i>
                        <span>Equipment Records</span>
                    </a>
                </li>
            @endif

            <!-- System Administrator Management -->
            @if($user->isSystemAdmin())
                <li class="sidebar-heading">System Administration</li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>User Accounts & Roles</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i>
                        <span>System Settings</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Activity Audit Logs</span>
                    </a>
                </li>
            @endif


        </ul>
    </div>

    <!-- User Profile & Sign Out Footer in Sidebar -->
    <div class="p-3 border-top border-secondary border-opacity-25 mt-auto">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.9rem;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden flex-grow-1">
                <div class="text-white small fw-bold text-truncate">{{ $user->name }}</div>
                <div class="text-muted" style="font-size: 0.75rem;">
                    <span class="badge bg-secondary-subtle text-light border border-secondary-subtle py-0 px-1">
                        {{ ucwords(str_replace('_', ' ', $user->role)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
