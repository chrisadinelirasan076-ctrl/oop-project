@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="auth-container-wide">
    <div class="card auth-card-split">
        <div class="row g-0">
            <!-- Left Branding & Visual Showcase Column -->
            <div class="col-lg-6 auth-showcase-panel">
                <div>
                    <!-- Top Logo and Brand Header -->
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="flex-shrink-0">
                            <!-- Custom Vector Academic Building Logo with Shield -->
                            <svg width="60" height="52" viewBox="0 0 60 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- Pediment Roof -->
                                <path d="M30 4L16 14H44L30 4Z" fill="#38bdf8"/>
                                <!-- Flagpole & Flag -->
                                <path d="M30 4V0" stroke="#7dd3fc" stroke-width="2"/>
                                <path d="M30 0L36 2.5L30 5" fill="#38bdf8"/>
                                <!-- Main Center Building -->
                                <rect x="18" y="14" width="24" height="34" rx="2" fill="#0284c7"/>
                                <!-- Windows -->
                                <rect x="21" y="17" width="5" height="7" rx="1" fill="#bae6fd"/>
                                <rect x="34" y="17" width="5" height="7" rx="1" fill="#bae6fd"/>
                                <!-- Left Wing -->
                                <rect x="4" y="20" width="14" height="28" rx="2" fill="#0369a1"/>
                                <rect x="8" y="24" width="6" height="8" rx="1" fill="#7dd3fc"/>
                                <rect x="8" y="36" width="6" height="8" rx="1" fill="#7dd3fc"/>
                                <!-- Right Wing -->
                                <rect x="42" y="20" width="14" height="28" rx="2" fill="#0369a1"/>
                                <rect x="46" y="24" width="6" height="8" rx="1" fill="#7dd3fc"/>
                                <rect x="46" y="36" width="6" height="8" rx="1" fill="#7dd3fc"/>
                                <!-- Base Foundation -->
                                <rect x="2" y="48" width="56" height="4" rx="2" fill="#38bdf8"/>
                                <!-- Center Shield Badge -->
                                <path d="M30 25L21 29.5V36.5C21 42 24.8 46.2 30 47.8C35.2 46.2 39 42 39 36.5V29.5L30 25Z" fill="#0284c7" stroke="#38bdf8" stroke-width="2"/>
                                <!-- Checkmark inside Shield -->
                                <path d="M25.5 36.5L28.5 39.5L34.5 33.5" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="h3 fw-bold mb-0 d-flex align-items-center" style="letter-spacing: -0.02em;">
                                <span class="text-white">Facili</span><span style="color: #00a8ff;">Track</span>
                            </h2>
                            <p class="text-white-50 small mb-0" style="font-size: 0.78rem; letter-spacing: 0.01em;">
                                Classroom Facility Damage Reporting &amp; Monitoring
                            </p>
                        </div>
                    </div>

                    <!-- Subtle Cyan Accent Line -->
                    <div style="width: 44px; height: 3px; background: #00a8ff; border-radius: 2px; margin-bottom: 1rem;"></div>

                    <!-- Tagline -->
                    <p class="text-white-50 small mb-4" style="line-height: 1.5; max-width: 400px;">
                        Report issues. Track progress. Maintain better learning spaces.
                    </p>

                    <!-- Classroom Showcase Image with Subtle Gradient Depth -->
                    <div class="position-relative rounded-4 overflow-hidden shadow-sm mb-4" style="height: 220px; border: 1px solid rgba(255, 255, 255, 0.12);">
                        <img src="{{ asset('images/login-classroom.jpg') }}" alt="Classroom Facility Interior" class="w-100 h-100 object-fit-cover">
                        <!-- Dark blue ambient gradient overlay matching design -->
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(9, 44, 76, 0.15) 0%, rgba(8, 38, 67, 0.65) 100%);"></div>
                    </div>
                </div>

                <!-- Bottom 3 Pillars (Safer Classrooms, Real-Time Tracking, Better Learning Environment) -->
                <div class="row g-2 pt-3 border-top border-white border-opacity-10 text-white">
                    <div class="col-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-shield-check text-info fs-5"></i>
                            <span class="fw-semibold" style="font-size: 0.8rem;">Safer Classrooms</span>
                        </div>
                        <p class="text-white-50 mb-0" style="font-size: 0.72rem; line-height: 1.35;">
                            Report damages quickly and easily.
                        </p>
                    </div>
                    <div class="col-4 border-start border-white border-opacity-10 ps-3">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-clock text-info fs-5"></i>
                            <span class="fw-semibold" style="font-size: 0.8rem;">Real-Time Tracking</span>
                        </div>
                        <p class="text-white-50 mb-0" style="font-size: 0.72rem; line-height: 1.35;">
                            Monitor status in one place.
                        </p>
                    </div>
                    <div class="col-4 border-start border-white border-opacity-10 ps-3">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-bank text-info fs-5"></i>
                            <span class="fw-semibold" style="font-size: 0.8rem;">Better Learning</span>
                        </div>
                        <p class="text-white-50 mb-0" style="font-size: 0.72rem; line-height: 1.35;">
                            Support a well-maintained campus.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Form Column (Sign In) -->
            <div class="col-lg-6 auth-form-panel d-flex flex-column justify-content-center">
                <!-- Header Center Shield Check Icon -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center">
                        <svg width="48" height="52" viewBox="0 0 48 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 2L4 9.5V21C4 33.5 12.5 45.1 24 48.5C35.5 45.1 44 33.5 44 21V9.5L24 2Z" fill="#0066ff" fill-opacity="0.08" stroke="#0066ff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16 25L21.5 30.5L32 19" stroke="#0066ff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h1 class="h3 fw-bold mb-1 mt-3" style="color: #0f172a; letter-spacing: -0.02em;">Welcome Back</h1>
                    <p class="text-muted small mb-0" style="font-size: 0.9rem;">Sign in to your FaciliTrack account</p>
                </div>

                <!-- Alert Messages -->
                @if(session('status'))
                    <div class="alert alert-success border-0 shadow-sm small py-2 px-3 mb-3">{{ session('status') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm small py-2 px-3 mb-3">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm small py-2 px-3 mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login.post') }}" class="mb-2">
                    @csrf

                    <!-- Institutional Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-dark mb-1">Institutional Email</label>
                        <div class="input-group custom-input-group">
                            <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2">
                                <i class="bi bi-envelope fs-6"></i>
                            </span>
                            <input type="email" class="form-control border-0 ps-1" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@school.edu">
                        </div>
                    </div>

                    <!-- Password with Live Eye Toggle -->
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-dark mb-1">Password</label>
                        <div class="input-group custom-input-group">
                            <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2">
                                <i class="bi bi-lock fs-6"></i>
                            </span>
                            <input type="password" class="form-control border-0 px-1" id="password" name="password" required placeholder="••••••••">
                            <span class="input-group-text bg-white border-0 text-muted pe-3 ps-2" id="togglePasswordBtn" style="cursor: pointer;" title="Toggle Password Visibility">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" checked>
                            <label class="form-check-label small text-muted" for="remember">
                                Remember me
                            </label>
                        </div>
                        <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}" class="small fw-semibold text-decoration-none" style="color: #0066ff;">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 signin-btn d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                        <span>Sign In to Portal</span>
                    </button>
                </form>

                <!-- OR Divider -->
                <div class="d-flex align-items-center my-4">
                    <hr class="flex-grow-1 border-secondary-subtle m-0">
                    <span class="px-3 text-muted small fw-medium" style="font-size: 0.75rem; letter-spacing: 0.05em;">OR</span>
                    <hr class="flex-grow-1 border-secondary-subtle m-0">
                </div>

                <!-- Registration Link & Notice -->
                <div class="text-center p-3 rounded-3" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                    <div class="small fw-semibold text-dark mb-1">
                        <i class="bi bi-shield-lock-fill text-primary me-1"></i> System Administrator Portal
                    </div>
                    <span class="text-muted small">New System Administrator?</span>
                    <a href="{{ route('register') }}" class="small fw-bold text-decoration-none ms-1" style="color: #0066ff;">
                        Register as System Administrator
                    </a>
                    <div class="text-muted mt-2" style="font-size: 0.72rem; line-height: 1.35;">
                        <i class="bi bi-info-circle me-1"></i> Maintenance Personnel, School Administrators, and Students/Teachers must use the login credentials created by the System Administrator.
                    </div>
                </div>

                <!-- Quick Role Switcher / Demo Credentials Helper -->
                <div class="mt-3 text-center">
                    <button class="btn btn-sm btn-link text-decoration-none text-muted p-0" type="button" data-bs-toggle="collapse" data-bs-target="#quickCredentialsCollapse" aria-expanded="false" style="font-size: 0.75rem;">
                        <i class="bi bi-key-fill me-1"></i> View System Roles &amp; Demo Credentials
                    </button>
                    <div class="collapse mt-2 text-start" id="quickCredentialsCollapse">
                        <div class="card card-body p-2 bg-light border-0 small" style="font-size: 0.73rem;">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-1 rounded bg-white border">
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-0">System Admin</span>
                                        <div class="fw-bold mt-1 text-truncate">sysadmin@school.edu</div>
                                        <div class="text-muted">Pass: password123</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-1 rounded bg-white border">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle py-0">School Admin</span>
                                        <div class="fw-bold mt-1 text-truncate">admin@school.edu</div>
                                        <div class="text-muted">Pass: password123</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-1 rounded bg-white border">
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle py-0">Maintenance</span>
                                        <div class="fw-bold mt-1 text-truncate">technician@school.edu</div>
                                        <div class="text-muted">Pass: password123</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-1 rounded bg-white border">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle py-0">Student/Teacher</span>
                                        <div class="fw-bold mt-1 text-truncate">student@school.edu</div>
                                        <div class="text-muted">Pass: password123</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        if (toggleBtn && passwordInput && toggleIcon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.classList.toggle('bi-eye', !isPassword);
                toggleIcon.classList.toggle('bi-eye-slash', isPassword);
            });
        }
    });
</script>
@endpush
