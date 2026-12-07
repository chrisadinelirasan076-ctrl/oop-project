@extends('layouts.auth')

@section('title', 'System Administrator Registration')

@section('content')
<div class="auth-container-wide" style="max-width: 580px;">
    <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
        <!-- Header banner with dark blue theme & admin shield -->
        <div class="p-4 text-center text-white" style="background: linear-gradient(165deg, #092c4c 0%, #082643 100%);">
            <div class="mb-2">
                <span class="d-inline-flex p-3 rounded-circle" style="background: rgba(0, 168, 255, 0.15); border: 1px solid rgba(0, 168, 255, 0.3);">
                    <i class="bi bi-shield-lock-fill fs-2" style="color: #00a8ff;"></i>
                </span>
            </div>
            <h3 class="fw-bold mb-1">System Administrator Registration</h3>
            <p class="text-white-50 small mb-0">FaciliTrack Campus Infrastructure Management System</p>
        </div>

        <div class="p-4 p-md-5 bg-white">
            <!-- Exclusive role notice -->
            <div class="alert alert-primary border-0 shadow-sm d-flex align-items-start gap-2 py-3 px-3 mb-4 rounded-3" style="background-color: #e0f2fe; color: #0369a1;">
                <i class="bi bi-info-circle-fill fs-5 mt-1 flex-shrink-0"></i>
                <div class="small">
                    <strong>Administrative Registration Portal:</strong> This registration form is strictly reserved for <strong>System Administrators</strong>. 
                    Other campus roles (<em>School Administrators</em>, <em>Maintenance Personnel</em>, and <em>Students/Teachers</em>) are provisioned directly by the System Administrator in User Management.
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm small mb-4 rounded-3">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please check the following errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <!-- Admin Full Name -->
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-dark">Administrator Full Name <span class="text-danger">*</span></label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2"><i class="bi bi-person-badge fs-6"></i></span>
                        <input type="text" class="form-control border-0 ps-1" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="e.g. Engr. David Reyes">
                    </div>
                </div>

                <!-- Admin Institutional Email -->
                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-dark">Official Institutional Email <span class="text-danger">*</span></label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2"><i class="bi bi-envelope fs-6"></i></span>
                        <input type="email" class="form-control border-0 ps-1" id="email" name="email" value="{{ old('email') }}" required placeholder="admin.infra@school.edu">
                    </div>
                </div>

                <!-- Department & Contact Phone -->
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label for="department" class="form-label small fw-semibold text-dark">Administrative Unit / Division</label>
                        <div class="custom-input-group">
                            <input type="text" class="form-control border-0" id="department" name="department" value="{{ old('department', 'Management Information Systems') }}" placeholder="e.g. Facilities & MIS">
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="phone" class="form-label small fw-semibold text-dark">Emergency Contact</label>
                        <div class="custom-input-group">
                            <input type="text" class="form-control border-0" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+63 9...">
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-dark">Master Account Password <span class="text-danger">*</span></label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2"><i class="bi bi-lock fs-6"></i></span>
                        <input type="password" class="form-control border-0 ps-1" id="password" name="password" required placeholder="Minimum 8 characters">
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-semibold text-dark">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group custom-input-group">
                        <span class="input-group-text bg-white border-0 text-muted ps-3 pe-2"><i class="bi bi-shield-check fs-6"></i></span>
                        <input type="password" class="form-control border-0 ps-1" id="password_confirmation" name="password_confirmation" required placeholder="Re-type password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 signin-btn mb-3 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-shield-plus fs-5"></i>
                    <span>Register as System Administrator</span>
                </button>
            </form>

            <div class="text-center pt-2 border-top">
                <span class="text-muted small">Already have an administrative or campus account?</span>
                <a href="{{ route('login') }}" class="small fw-bold text-decoration-none ms-1" style="color: #0066ff;">
                    Sign In to Portal
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
