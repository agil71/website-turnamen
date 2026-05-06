<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Turnamen Free Fire Samarinda</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #e0e7ff;
            --dark: #0f172a;
            --dark-medium: #1e293b;
            --gray: #64748b;
            --gray-light: #cbd5e1;
            --gray-100: #f1f5f9;
            --white: #ffffff;
            --success: #22c55e;
            --error: #ef4444;
            --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--gray-100);
            color: var(--dark);
            min-height: 100vh;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-light);
            padding: 0.875rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.375rem;
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand span {
            background: linear-gradient(135deg, var(--primary) 0%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .navbar-brand i {
            color: var(--primary);
        }
        .nav-link {
            color: var(--gray) !important;
            font-weight: 600;
            font-size: 0.9375rem;
            text-decoration: none;
            padding: 0.5rem 1rem !important;
            border-radius: 10px;
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            color: var(--dark) !important;
            background: var(--gray-100);
        }
        .btn-primary {
            background: var(--primary);
            border: none;
            color: var(--white);
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .btn-primary:hover {
            background: var(--primary-hover);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
        }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary i { font-size: 1rem; }
        .btn-outline {
            border: 1.5px solid var(--gray-light);
            color: var(--gray);
            background: var(--white);
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.625rem 1.25rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-outline:hover {
            border-color: var(--gray);
            color: var(--dark);
            background: var(--white);
        }
        .btn-sm {
            font-size: 0.8125rem;
            padding: 0.5rem 0.875rem;
            border-radius: 8px;
        }
        .card {
            background: var(--white);
            border: 1px solid var(--gray-light);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            transform: translateY(-4px);
        }
        .card-body {
            padding: 1.5rem;
        }
        .badge {
            background: var(--primary);
            color: var(--white);
            padding: 0.3125rem 0.75rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        .badge.success { background: var(--success); }
        .badge.warning { background: var(--warning); }
        .badge.error { background: var(--error); }
        .badge.gray { background: var(--gray); }
        .form-control {
            background: var(--white);
            border: 1.5px solid var(--gray-light);
            color: var(--dark);
            padding: 0.8125rem 1rem;
            border-radius: 12px;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }
        .form-control::placeholder { color: var(--gray); }
        .form-label {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9375rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        .hero {
            background: var(--white);
            padding: 4rem 0;
            border-bottom: 1px solid var(--gray-light);
        }
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }
        .hero-title span {
            background: linear-gradient(135deg, var(--primary) 0%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-subtitle {
            color: var(--gray);
            font-size: 1.25rem;
            margin-top: 1rem;
        }
        .footer {
            background: var(--white);
            border-top: 1px solid var(--gray-light);
            padding: 2rem 0;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
        }
        .text-muted { color: var(--gray); }
        .text-primary { color: var(--primary); }
        .font-medium { font-weight: 600; }
        .font-semibold { font-weight: 700; }
        .rounded-xl { border-radius: 16px; }
        .rounded-2xl { border-radius: 20px; }
        
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .container { padding-left: 1.25rem; padding-right: 1.25rem; }
        }
    </style>
</head>
<body x-data="{ toast: '', type: 'success', show: false }">
    <nav class="navbar sticky-top">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between w-100">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <i class="bi bi-controller"></i>
                    <span>FFBG Samarinda</span>
                </a>
                <div class="d-flex align-items-center gap-3">
                    <a class="nav-link d-none d-md-block" href="{{ route('home') }}">Beranda</a>
                    <a class="nav-link d-none d-md-block" href="{{ route('status') }}">Status</a>
                    @auth('admin')
                    <a class="nav-link d-none d-md-block" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
                    </form>
                    @else
                    <a class="btn btn-outline btn-sm" href="{{ route('login') }}"><i class="bi bi-person-badge"></i> Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0 text-muted" style="font-size: 0.9375rem;">
                &copy; 2026 FFBG Samarinda
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>