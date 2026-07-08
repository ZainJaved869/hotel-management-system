<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>{{ $settings['hotel_name'] ?? 'Hotel System' }} - @yield('title')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F5D76E;
            --gold-dark: #B8860B;
            --gold-glow: rgba(212, 175, 55, 0.4);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0a0a0a;
        }
        .premium-font { font-family: 'Playfair Display', serif; }
        .gold-text { color: var(--gold); }

        /* Full‑screen hotel background */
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
            background: rgba(0,0,0,0.6);
            z-index: 1;
        }

        /* Glass card */
        .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(212, 175, 55, 0.25);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5), 0 0 30px rgba(212, 175, 55, 0.08);
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            border-color: rgba(212, 175, 55, 0.4);
            box-shadow: 0 20px 50px rgba(0,0,0,0.7), 0 0 50px rgba(212, 175, 55, 0.15);
        }

        .gold-icon-ring {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(212, 175, 55, 0.15);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--gold);
            margin: 0 auto 20px;
            border: 2px solid var(--gold);
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.2);
        }

        .btn-gold {
            background: var(--gold);
            color: #0a0a0a;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            min-height: 48px;
        }
        .btn-gold:hover {
            background: var(--gold-light);
            box-shadow: 0 0 30px var(--gold-glow);
            transform: scale(1.03);
            color: #0a0a0a;
        }
        .btn-outline-gold {
            background: transparent;
            color: var(--gold);
            border: 2px solid var(--gold);
            font-weight: 600;
            transition: all 0.3s ease;
            min-height: 48px;
        }
        .btn-outline-gold:hover {
            background: var(--gold);
            color: #0a0a0a;
            box-shadow: 0 0 30px var(--gold-glow);
            transform: scale(1.03);
        }

        .form-control-gold {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
            color: #fff !important;
            border-radius: 0.75rem !important;
            min-height: 48px;
        }
        .form-control-gold:focus {
            border-color: var(--gold) !important;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
            background: rgba(255, 255, 255, 0.12) !important;
        }
        .form-control-gold::placeholder { color: rgba(255,255,255,0.5); }
        .gold-link { color: var(--gold); text-decoration: none; font-weight: 600; }
        .gold-link:hover { color: var(--gold-light); text-decoration: underline; }

        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 0.9s ease forwards;
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 576px) {
            .glass-card { padding: 1.5rem !important; }
            .display-2 { font-size: 2.5rem !important; }
            .lead.fs-3 { font-size: 1.25rem !important; }
            .btn { font-size: 1rem !important; padding: 0.5rem 1rem !important; }
            .gold-icon-ring { width: 60px; height: 60px; font-size: 2rem; }
        }
    </style>
</head>
<body>
    <!-- Background -->
    <div class="hotel-bg"></div>

    <!-- Content -->
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>