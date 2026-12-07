<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In') - FaciliTrack Classroom Damage Reporting System</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-primary: #0066ff;
            --brand-primary-hover: #0052cc;
            --brand-navy-900: #08213d;
            --brand-navy-800: #0b2f56;
            --brand-navy-700: #0e3d6e;
            --brand-cyan: #00a8ff;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #eef6fd;
            background-image: 
                radial-gradient(circle at 0% 0%, rgba(186, 230, 253, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(186, 230, 253, 0.85) 0%, transparent 45%),
                radial-gradient(circle at 100% 0%, rgba(224, 242, 254, 0.7) 0%, transparent 35%),
                radial-gradient(circle at 0% 100%, rgba(224, 242, 254, 0.7) 0%, transparent 35%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            color: #1e293b;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle ambient university background silhouettes */
        .bg-decorations {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-shape-top-left {
            position: absolute;
            top: -120px;
            left: -120px;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(186, 230, 253, 0.6) 0%, rgba(186, 230, 253, 0) 70%);
            border-radius: 50%;
            filter: blur(40px);
        }

        .bg-shape-bottom-right {
            position: absolute;
            bottom: -150px;
            right: -150px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(186, 230, 253, 0.7) 0%, rgba(186, 230, 253, 0) 70%);
            border-radius: 50%;
            filter: blur(50px);
        }

        /* Ambient faint building silhouette on right edge */
        .bg-building-silhouette {
            position: absolute;
            right: 2%;
            top: 20%;
            opacity: 0.12;
            width: 260px;
            height: 380px;
            filter: drop-shadow(0 10px 20px rgba(0, 102, 255, 0.1));
        }

        /* Main split card container */
        .auth-container-wide {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1040px;
            margin: auto;
        }

        .auth-card-split {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 
                0 30px 60px -12px rgba(10, 37, 64, 0.18),
                0 18px 36px -18px rgba(0, 0, 0, 0.12),
                0 0 0 1px rgba(255, 255, 255, 0.9);
            overflow: hidden;
            border: none;
        }

        /* Left Showcase Column */
        .auth-showcase-panel {
            background: linear-gradient(165deg, #092c4c 0%, #082643 45%, #051c33 100%);
            color: #ffffff;
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .auth-showcase-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at top right, rgba(0, 168, 255, 0.12) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Form Inputs */
        .custom-input-group {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.2s ease-in-out;
            background: #ffffff;
        }

        .custom-input-group:focus-within {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.12);
        }

        .custom-input-group .form-control {
            border: none !important;
            padding: 0.75rem 0.85rem;
            font-size: 0.92rem;
            color: #1e293b;
            box-shadow: none !important;
        }

        .custom-input-group .form-control::placeholder {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .custom-input-group .input-group-text {
            border: none !important;
            color: #64748b;
        }

        /* Sign in button */
        .signin-btn {
            background-color: var(--brand-primary) !important;
            border-color: var(--brand-primary) !important;
            color: #ffffff !important;
            border-radius: 10px !important;
            padding: 0.82rem 1.5rem !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            box-shadow: 0 8px 20px -4px rgba(0, 102, 255, 0.4) !important;
            transition: all 0.2s ease-in-out !important;
        }

        .signin-btn:hover {
            background-color: var(--brand-primary-hover) !important;
            border-color: var(--brand-primary-hover) !important;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px -4px rgba(0, 102, 255, 0.5) !important;
        }

        .signin-btn:active {
            transform: translateY(0);
        }

        .form-check-input:checked {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        /* Right Form Panel */
        .auth-form-panel {
            padding: 3.25rem 3.5rem;
            background: #ffffff;
        }

        @media (max-width: 991.98px) {
            .auth-showcase-panel {
                padding: 2.25rem 2rem;
            }
            .auth-form-panel {
                padding: 2.5rem 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Background Abstract Curved Layers -->
    <div class="bg-decorations" aria-hidden="true">
        <div class="bg-shape-top-left"></div>
        <div class="bg-shape-bottom-right"></div>
        <!-- School Building Silhouette Graphic -->
        <svg class="bg-building-silhouette d-none d-lg-block" viewBox="0 0 100 140" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 0L35 15H65L50 0Z" fill="#0066ff"/>
            <rect x="42" y="15" width="16" height="30" fill="#0066ff"/>
            <rect x="15" y="45" width="70" height="95" rx="3" fill="#0066ff"/>
            <rect x="25" y="55" width="12" height="18" rx="2" fill="#eef6fd"/>
            <rect x="44" y="55" width="12" height="18" rx="2" fill="#eef6fd"/>
            <rect x="63" y="55" width="12" height="18" rx="2" fill="#eef6fd"/>
            <rect x="25" y="85" width="12" height="18" rx="2" fill="#eef6fd"/>
            <rect x="44" y="85" width="12" height="18" rx="2" fill="#eef6fd"/>
            <rect x="63" y="85" width="12" height="18" rx="2" fill="#eef6fd"/>
        </svg>
    </div>

    <!-- Main Dynamic Content -->
    @yield('content')

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
