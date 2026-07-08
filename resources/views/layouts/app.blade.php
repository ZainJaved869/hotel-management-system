<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F5D76E;
            --gold-dark: #B8860B;
            --gold-glow: rgba(212, 175, 55, 0.4);
            --sidebar-width: 260px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            color: #fff;
            min-height: 100vh;
        }
        .gold-text { color: var(--gold); }

        .hotel-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
            z-index: 0;
        }
        .hotel-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.65);
            z-index: 1;
        }

        .top-nav {
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding: 0.5rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1050;
            box-shadow: 0 4px 30px rgba(0,0,0,0.6);
            height: 60px;
        }
        .top-nav .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--gold) !important;
        }
        .top-nav .navbar-brand small {
            font-size: 0.55rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.4);
            display: block;
            margin-top: -4px;
        }
        .top-nav .nav-link {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            transition: 0.3s;
        }
        .top-nav .nav-link:hover {
            color: var(--gold);
            background: rgba(212,175,55,0.1);
        }
        .top-nav .dropdown-menu {
            background: rgba(10,10,10,0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(212,175,55,0.2);
            border-radius: 12px;
        }
        .top-nav .dropdown-item {
            color: rgba(255,255,255,0.85);
            transition: 0.2s;
        }
        .top-nav .dropdown-item:hover {
            background: rgba(212,175,55,0.1);
            color: var(--gold);
        }
        .top-nav .dropdown-item i { width: 20px; color: var(--gold); }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold), #b8860b);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #0a0a0a;
            border: 2px solid var(--gold);
            box-shadow: 0 0 15px rgba(212,175,55,0.2);
            transition: 0.3s;
        }
        .user-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(212,175,55,0.4);
        }
        .top-nav .user-dropdown .dropdown-toggle::after { display: none; }

        .sidebar {
            position: fixed;
            top: 60px;
            left: 0;
            width: var(--sidebar-width);
            height: calc(100vh - 60px);
            background: rgba(10, 10, 10, 0.92);
            backdrop-filter: blur(24px) saturate(200%);
            -webkit-backdrop-filter: blur(24px) saturate(200%);
            border-right: 1px solid rgba(212, 175, 55, 0.15);
            overflow-y: auto;
            padding: 1rem 0;
            z-index: 1040;
            transition: transform 0.3s ease;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 10px; }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            margin: 0.1rem 0.5rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            color: rgba(212,175,55,0.7);
            transition: 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(212,175,55,0.15);
            color: var(--gold);
        }
        .sidebar .nav-link:hover i,
        .sidebar .nav-link.active i {
            color: var(--gold);
        }
        .sidebar .nav-section-header {
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.3);
            padding: 0.5rem 1.2rem 0.2rem;
            border-bottom: 1px solid rgba(212,175,55,0.1);
            margin: 0.5rem 0.5rem 0.2rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 60px);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(212, 175, 55, 0.15);
            border-radius: 1.25rem;
            padding: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            transition: all 0.3s;
        }
        .glass-card:hover {
            border-color: rgba(212, 175, 55, 0.3);
            box-shadow: 0 8px 40px rgba(0,0,0,0.6);
        }

        /* Search buttons golden */
        .btn:has(.bi-search) {
            background: var(--gold) !important;
            color: #0a0a0a !important;
            border: none !important;
        }
        .btn:has(.bi-search):hover {
            background: var(--gold-light) !important;
            color: #0a0a0a !important;
            box-shadow: 0 0 20px var(--gold-glow) !important;
        }

        .btn-gold {
            background: var(--gold) !important;
            color: #0a0a0a !important;
            border: none !important;
            font-weight: 600;
            transition: all 0.3s ease;
            min-height: 48px;
        }
        .btn-gold:hover {
            background: var(--gold-light) !important;
            color: #0a0a0a !important;
            box-shadow: 0 0 30px var(--gold-glow) !important;
            transform: scale(1.02);
        }
        .btn-outline-gold {
            background: transparent !important;
            color: var(--gold) !important;
            border: 2px solid var(--gold) !important;
            font-weight: 600;
            transition: all 0.3s ease;
            min-height: 48px;
        }
        .btn-outline-gold:hover {
            background: var(--gold) !important;
            color: #0a0a0a !important;
            box-shadow: 0 0 30px var(--gold-glow) !important;
        }

        .form-control-gold {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
            color: #fff !important;
            border-radius: 0.75rem !important;
            min-height: 48px;
        }
        .form-control-gold:focus {
            border-color: var(--gold) !important;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.2) !important;
        }
        .form-control-gold::placeholder { color: rgba(255,255,255,0.4) !important; }
        .form-select.form-control-gold {
            background-color: rgba(255,255,255,0.05) !important;
            color: #fff !important;
        }
        .form-select.form-control-gold option { background: #0a0a0a; color: #fff; }

        /* ================================================
               MOBILE RESPONSIVENESS – ENHANCED HAMBURGER
            ================================================ */
        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                top: 60px;
                height: calc(100vh - 60px);
                background: rgba(10, 10, 10, 0.95);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            .top-nav .navbar-brand {
                font-size: 1rem;
            }
            .top-nav .navbar-brand small {
                font-size: 0.5rem;
            }
            /* Hamburger icon – big and gold */
            .navbar-toggler {
                border: 1px solid var(--gold) !important;
                border-radius: 8px !important;
                padding: 0.2rem 0.6rem !important;
                margin-right: 0.5rem !important;
            }
            .navbar-toggler-icon {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(212,175,55,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='3' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
                width: 2rem !important;
                height: 2rem !important;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 60px;
                left: 0;
                width: 100%;
                height: calc(100vh - 60px);
                background: rgba(0,0,0,0.5);
                z-index: 1039;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }
    </style>
</head>
<body>

    <!-- Hotel background -->
    <div class="hotel-bg"></div>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Top Navbar -->
    <nav class="top-nav navbar navbar-expand">
        <div class="container-fluid">
            <!-- Hamburger button – visible only on mobile, big & gold -->
            <button class="navbar-toggler border-0 d-md-none" type="button" onclick="toggleSidebar()" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                🏨 {{ \App\Models\Setting::where('key','hotel_name')->value('value') ?? 'Hotel' }}
                <small>Management System</small>
            </a>

            <!-- User -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown user-dropdown">
                    <a class="nav-link d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                        <span class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="d-none d-md-inline text-white-50">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-header">Signed in as</span></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item" style="background:none; border:none; width:100%; text-align:left;">
                                    <i class="bi bi-box-arrow-left"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        @include('layouts.partials.sidebar')
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('active');
        }
        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggler = document.querySelector('.navbar-toggler');
            if (window.innerWidth < 768 &&
                !sidebar.contains(e.target) &&
                !toggler.contains(e.target) &&
                sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                overlay.classList.remove('active');
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>