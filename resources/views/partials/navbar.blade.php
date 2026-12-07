@php
    $user = auth()->user();
    $unreadNotifications = $user ? $user->unreadNotifications()->latest()->take(5)->get() : collect();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
    
    // Extract initials (e.g., Chris Adine -> CA)
    $initials = 'U';
    if ($user && $user->name) {
        $parts = preg_split('/\s+/', trim($user->name));
        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
    }
@endphp

<header class="top-navbar bg-white border-bottom py-2 px-3 px-md-4 d-flex align-items-center justify-content-between sticky-top">
    <!-- Left: Sidebar Toggle & Location -->
    <div class="d-flex align-items-center gap-3">
        <!-- Sidebar Toggle on Mobile -->
        <button class="btn btn-sm btn-link text-dark p-1 me-1 text-decoration-none" id="sidebarToggle" type="button" aria-label="Toggle Navigation">
            <i class="bi bi-list fs-4"></i>
        </button>

        <!-- Location Badge -->
        <div class="d-flex align-items-center gap-2 text-secondary small" style="font-size: 0.88rem;">
            <i class="bi bi-geo-alt text-primary fs-6"></i>
            <span class="fw-medium text-slate-700">Digos City, Davao del Sur</span>
        </div>
    </div>

    <!-- Right: Notification Bell & User Profile (Report Damage button removed as requested) -->
    <div class="d-flex align-items-center gap-3">
        <!-- Notifications Dropdown -->
        <div class="dropdown">
            <button class="btn btn-link text-secondary p-1 position-relative text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                <i class="bi bi-bell fs-5 text-slate-600"></i>
                @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 320px; max-width: 90vw;">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                    <span class="fw-bold small">Notifications ({{ $unreadCount }} unread)</span>
                    @if($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read_all') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 text-decoration-none small text-muted">Mark all read</button>
                        </form>
                    @endif
                </div>
                <div class="list-group list-group-flush overflow-auto" style="max-height: 280px;">
                    @forelse($unreadNotifications as $notif)
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}" class="m-0">
                            @csrf
                            <button type="submit" class="list-group-item list-group-item-action p-3 text-start border-bottom">
                                <div class="d-flex w-100 justify-content-between mb-1">
                                    <h6 class="mb-0 small fw-bold text-{{ $notif->type === 'danger' ? 'danger' : 'dark' }}">{{ $notif->title }}</h6>
                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $notif->created_at->diffForHumans(null, true) }}</small>
                                </div>
                                <p class="mb-0 text-muted small text-truncate">{{ $notif->message }}</p>
                            </button>
                        </form>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-check2-circle fs-3 text-success d-block mb-1"></i>
                            No unread notifications!
                        </div>
                    @endforelse
                </div>
                <div class="p-2 border-top text-center bg-light">
                    <a href="{{ route('notifications.index') }}" class="small text-decoration-none fw-semibold">View All Notifications</a>
                </div>
            </div>
        </div>

        <!-- User Menu Dropdown -->
        <div class="dropdown">
            <button class="btn btn-link text-decoration-none d-flex align-items-center gap-2 p-1 pe-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <!-- Avatar circle matching screenshot -->
                <div class="avatar-initials-badge">
                    {{ $initials }}
                </div>
                <span class="small fw-semibold text-slate-800 d-none d-sm-inline">{{ $user ? $user->name : 'User' }}</span>
                <i class="bi bi-chevron-down text-muted" style="font-size: 0.75rem;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2 mt-2">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-bold small text-slate-900">{{ $user ? $user->name : 'User' }}</div>
                    <div class="text-muted small text-truncate" style="font-size: 0.75rem;">{{ $user ? $user->email : '' }}</div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mt-1 py-0.5 px-2" style="font-size: 0.7rem;">
                        {{ $user ? ucwords(str_replace('_', ' ', $user->role)) : '' }}
                    </span>
                </li>
                <li>
                    <a class="dropdown-item small d-flex align-items-center gap-2 py-2" href="{{ route('profile') }}">
                        <i class="bi bi-person text-muted"></i> My Account &amp; Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item small text-danger d-flex align-items-center gap-2 py-2">
                            <i class="bi bi-box-arrow-right"></i> Sign Out
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
