<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiketKu — Platform E-Ticketing Event Terbaik</title>
    <meta name="description" content="TiketKu adalah platform e-ticketing terpercaya untuk konser, seminar, dan acara eksklusif. Pesan tiketmu sekarang dengan mudah dan aman.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4F46E5;
            --primary-dark: #3730A3;
            --primary-light: #818CF8;
            --secondary: #7C3AED;
            --accent: #EC4899;
            --surface: #ffffff;
            --bg: #f8fafc;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { font-family: 'Outfit', sans-serif; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        .navbar-custom {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--text);
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }

        .nav-btn-login {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 12px;
            padding: 0.5rem 1.4rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .nav-btn-login:hover {
            background: var(--primary);
            color: white;
        }

        .nav-btn-register {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            border-radius: 12px;
            padding: 0.55rem 1.4rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.95rem;
            box-shadow: 0 4px 14px rgba(79,70,229,0.3);
        }

        .nav-btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79,70,229,0.4);
            color: white;
        }

        /* ── HERO ── */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #2e1065 100%);
            padding: 6rem 0 4rem;
        }

        .hero-bg-shapes {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .hero-bg-shapes span {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.35;
        }

        .shape-a {
            width: 500px; height: 500px;
            background: #4f46e5;
            top: -100px; left: -100px;
            animation: drift 18s infinite alternate;
        }

        .shape-b {
            width: 400px; height: 400px;
            background: #7c3aed;
            bottom: -100px; right: -100px;
            animation: drift 14s infinite alternate-reverse;
        }

        .shape-c {
            width: 300px; height: 300px;
            background: #ec4899;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: drift 20s infinite alternate;
        }

        @keyframes drift {
            from { transform: translate(0, 0); }
            to   { transform: translate(60px, -60px); }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            color: #a5b4fc;
            border-radius: 50px;
            padding: 0.45rem 1.2rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            letter-spacing: 0.5px;
        }

        .hero-badge .dot {
            width: 8px; height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.3); }
        }

        .hero-title {
            font-size: clamp(2.8rem, 6vw, 5rem);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -2px;
            color: white;
            margin-bottom: 1.5rem;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, #818cf8, #ec4899, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.7);
            line-height: 1.7;
            max-width: 540px;
            margin-bottom: 2.5rem;
            font-weight: 400;
        }

        .hero-cta-group {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 1rem 2rem;
            font-size: 1.05rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 8px 25px rgba(79,70,229,0.4);
            transition: all 0.3s ease;
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 35px rgba(79,70,229,0.5);
            color: white;
        }

        .btn-hero-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 16px;
            padding: 1rem 2rem;
            font-size: 1.05rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .btn-hero-secondary:hover {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateY(-2px);
        }

        /* Hero Stats */
        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 3.5rem;
            flex-wrap: wrap;
        }

        .stat-item .stat-number {
            font-size: 2rem;
            font-weight: 900;
            color: white;
            letter-spacing: -1px;
        }

        .stat-item .stat-label {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
            font-weight: 500;
        }

        /* Hero Image / Mockup */
        .hero-mockup {
            position: relative;
            animation: float-card 6s ease-in-out infinite;
        }

        @keyframes float-card {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .ticket-card-mock {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 2rem;
            max-width: 360px;
            margin-left: auto;
        }

        .ticket-card-mock .event-tag {
            display: inline-block;
            background: rgba(99,102,241,0.3);
            color: #a5b4fc;
            border-radius: 8px;
            padding: 0.3rem 0.8rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .ticket-card-mock h3 {
            color: white;
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .ticket-card-mock .meta {
            color: rgba(255,255,255,0.55);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .ticket-card-mock .meta i {
            color: #818cf8;
            margin-right: 0.4rem;
        }

        .ticket-qr-area {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .ticket-qr-area .qr-placeholder {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #1e1b4b, #3730a3);
            border-radius: 8px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ticket-perforated {
            border-top: 2px dashed rgba(255,255,255,0.2);
            padding-top: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .avatar-row {
            display: flex;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.3);
            margin-left: -10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }

        .avatar-circle:first-child { margin-left: 0; }

        /* ── STATS BAR ── */
        .stats-bar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 2rem 0;
        }

        .stats-bar .stat-block {
            text-align: center;
            padding: 0.5rem 1rem;
            border-right: 1px solid var(--border);
        }

        .stats-bar .stat-block:last-child { border-right: none; }

        .stats-bar .stat-num {
            font-size: 2.2rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }

        .stats-bar .stat-desc {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ── EVENTS SECTION ── */
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-badge {
            display: inline-block;
            background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(124,58,237,0.1));
            color: var(--primary);
            border: 1px solid rgba(79,70,229,0.2);
            border-radius: 50px;
            padding: 0.4rem 1.2rem;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            letter-spacing: -1px;
            color: var(--text);
        }

        .section-sub {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 520px;
            margin: 0 auto;
        }

        /* ── EVENT CARDS ── */
        .event-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            height: 100%;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }

        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 50px rgba(0,0,0,0.1);
            border-color: rgba(79,70,229,0.3);
            color: inherit;
        }

        .event-poster {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .event-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .event-card:hover .event-poster img {
            transform: scale(1.05);
        }

        .event-poster-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .event-poster-placeholder i {
            font-size: 3rem;
            color: rgba(255,255,255,0.4);
        }

        .event-kategori-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(255,255,255,0.95);
            color: var(--primary);
            border-radius: 8px;
            padding: 0.3rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .event-date-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 10px;
            padding: 0.4rem 0.75rem;
            font-size: 0.78rem;
            font-weight: 700;
            text-align: center;
            line-height: 1.3;
        }

        .event-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .event-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 0.5rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-meta-row {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-muted);
            font-size: 0.88rem;
            margin-bottom: 0.4rem;
        }

        .event-meta-row i {
            color: var(--primary);
            font-size: 0.95rem;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }

        .event-price {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary);
        }

        .event-price .price-free {
            color: #10b981;
        }

        .btn-event-detail {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.45rem 1.1rem;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-event-detail:hover {
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }

        .quota-bar-wrap {
            margin-bottom: 0.75rem;
        }

        .quota-bar-wrap small {
            font-size: 0.8rem;
            color: var(--text-muted);
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.3rem;
        }

        .quota-bar {
            height: 5px;
            background: #f1f5f9;
            border-radius: 99px;
            overflow: hidden;
        }

        .quota-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            border-radius: 99px;
            transition: width 0.6s ease;
        }

        /* ── FEATURES ── */
        .features-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            padding: 6rem 0;
        }

        .feature-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            background: rgba(255,255,255,0.08);
            transform: translateY(-5px);
            border-color: rgba(129,140,248,0.4);
        }

        .feature-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.25rem;
        }

        .feature-title {
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.6rem;
        }

        .feature-desc {
            color: rgba(255,255,255,0.55);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        /* ── HOW IT WORKS ── */
        .how-section {
            padding: 6rem 0;
            background: var(--bg);
        }

        .step-card {
            text-align: center;
            padding: 2rem 1.5rem;
        }

        .step-number {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-size: 1.5rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 20px rgba(79,70,229,0.35);
        }

        .step-title {
            font-size: 1.1rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .step-desc {
            color: var(--text-muted);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        .step-connector {
            position: absolute;
            top: 32px;
            left: 60%;
            width: 80%;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            opacity: 0.3;
        }

        /* ── CTA BANNER ── */
        .cta-section {
            padding: 6rem 0;
            background: white;
        }

        .cta-box {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 60%, #ec4899 100%);
            border-radius: 32px;
            padding: 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-box::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
        }

        .cta-box::after {
            content: '';
            position: absolute;
            bottom: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
        }

        .cta-box h2 {
            color: white;
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 900;
            letter-spacing: -1px;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .cta-box p {
            color: rgba(255,255,255,0.8);
            font-size: 1.1rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .btn-cta-white {
            background: white;
            color: var(--primary);
            border: none;
            border-radius: 16px;
            padding: 1rem 2.5rem;
            font-size: 1.05rem;
            font-weight: 800;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .btn-cta-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 35px rgba(0,0,0,0.2);
            color: var(--primary);
        }

        /* ── FOOTER ── */
        footer {
            background: #0f172a;
            color: rgba(255,255,255,0.6);
            padding: 3rem 0 1.5rem;
            font-size: 0.9rem;
        }

        footer .footer-brand {
            font-size: 1.3rem;
            font-weight: 800;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 0.75rem;
            text-decoration: none;
        }

        footer a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: color 0.2s;
        }

        footer a:hover {
            color: #818cf8;
        }

        footer .footer-divider {
            border-color: rgba(255,255,255,0.08);
            margin: 2rem 0 1.5rem;
        }

        .no-events-placeholder {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        /* Scroll reveal utility */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    {{-- ══ NAVBAR ══ --}}
    <nav class="navbar-custom">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('home') }}" class="navbar-brand-custom">
                    <div class="brand-icon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                    </div>
                    TiketKu
                </a>

                <div class="d-flex align-items-center gap-3">
                    @auth
                        @if(Auth::user()->isPanitia())
                            <a href="{{ route('panitia.dashboard') }}" class="nav-btn-register">
                                <i class="bi bi-grid me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('peserta.dashboard') }}" class="nav-btn-register">
                                <i class="bi bi-grid me-1"></i> Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="nav-btn-login d-none d-sm-inline-flex">Masuk</a>
                        <a href="{{ route('register') }}" class="nav-btn-register">
                            <i class="bi bi-person-plus me-1"></i> Daftar Gratis
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ══ HERO SECTION ══ --}}
    <section class="hero-section">
        <div class="hero-bg-shapes">
            <span class="shape-a"></span>
            <span class="shape-b"></span>
            <span class="shape-c"></span>
        </div>

        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center g-5">
                {{-- Left content --}}
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <span class="dot"></span>
                        Platform Terpercaya #1 di Indonesia
                    </div>

                    <h1 class="hero-title">
                        Temukan &amp; Pesan<br>
                        <span class="gradient-text">Event Impianmu</span><br>
                        Sekarang
                    </h1>

                    <p class="hero-subtitle">
                        TiketKu hadir untuk memudahkan pembelian tiket event favoritmu — mulai dari konser, seminar, hingga festival budaya — dengan aman, cepat, dan terpercaya.
                    </p>

                    <div class="hero-cta-group">
                        @auth
                            <a href="{{ route('peserta.events') }}" class="btn-hero-primary">
                                <i class="bi bi-search"></i> Cari Event
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-hero-primary">
                                <i class="bi bi-rocket-takeoff"></i> Mulai Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="btn-hero-secondary">
                                <i class="bi bi-box-arrow-in-right"></i> Sudah Punya Akun
                            </a>
                        @endauth
                    </div>

                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $totalEvents }}+</div>
                            <div class="stat-label">Event Tersedia</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $totalPeserta }}+</div>
                            <div class="stat-label">Tiket Terjual</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">100%</div>
                            <div class="stat-label">Aman & Terpercaya</div>
                        </div>
                    </div>
                </div>

                {{-- Right: Ticket Card Mockup --}}
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-mockup">
                        <div class="ticket-card-mock">
                            <div class="event-tag">🎵 Konser Musik</div>
                            <h3>Sound of Tomorrow<br>2026</h3>
                            <div class="meta">
                                <div><i class="bi bi-calendar3"></i> 25 Agustus 2026</div>
                                <div><i class="bi bi-geo-alt"></i> JIExpo Kemayoran, Jakarta</div>
                            </div>
                            <div class="ticket-qr-area">
                                <div class="qr-placeholder">
                                    <i class="bi bi-qr-code" style="font-size:2.5rem; color: #818cf8;"></i>
                                </div>
                            </div>
                            <div class="ticket-perforated">
                                <div>
                                    <div style="font-size:0.8rem;color:rgba(255,255,255,0.5);">Peserta</div>
                                    <div style="font-size:0.95rem;font-weight:700;color:white;">1.240 Orang</div>
                                </div>
                                <div class="avatar-row">
                                    @php
                                        $colors = ['#4f46e5','#7c3aed','#ec4899','#f59e0b'];
                                        $initials = ['AR','BK','CD','+9'];
                                    @endphp
                                    @foreach($colors as $i => $color)
                                        <div class="avatar-circle" style="background:{{$color}};">{{$initials[$i]}}</div>
                                    @endforeach
                                </div>
                                <div style="background: linear-gradient(135deg,#10b981,#059669);color:white;border-radius:10px;padding:0.4rem 1rem;font-size:0.8rem;font-weight:700;">
                                    VERIFIED
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ STATS BAR ══ --}}
    <div class="stats-bar">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <div class="stat-num">{{ $totalEvents }}+</div>
                        <div class="stat-desc">Event Aktif</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <div class="stat-num">{{ $totalPeserta }}+</div>
                        <div class="stat-desc">Tiket Terjual</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <div class="stat-num">100%</div>
                        <div class="stat-desc">QR Scan Akurat</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-block">
                        <div class="stat-num">24/7</div>
                        <div class="stat-desc">Layanan Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ UPCOMING EVENTS ══ --}}
    <section class="py-5 py-lg-6" style="padding: 5rem 0;">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">📅 Event Mendatang</div>
                <h2 class="section-title">Acara Terbaru & Populer</h2>
                <p class="section-sub">Jangan sampai ketinggalan event seru yang akan datang. Segera amankan tiketmu!</p>
            </div>

            @if($upcomingEvents->count() > 0)
                <div class="row g-4">
                    @foreach($upcomingEvents as $event)
                        <div class="col-sm-6 col-lg-4 reveal" style="transition-delay: {{ $loop->index * 0.08 }}s;">
                            <a href="{{ route('login') }}" class="event-card">
                                <div class="event-poster">
                                    @if($event->poster_event)
                                        <img src="{{ asset('storage/' . $event->poster_event) }}" alt="{{ $event->nama_event }}">
                                    @else
                                        <div class="event-poster-placeholder"
                                             style="background: linear-gradient(135deg,
                                             {{ ['#4f46e5,#7c3aed','#0ea5e9,#6366f1','#ec4899,#f43f5e','#f59e0b,#ef4444','#10b981,#0ea5e9','#8b5cf6,#ec4899'][$loop->index % 6] }});">
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
                                    @endif

                                    @if($event->kategori)
                                        <span class="event-kategori-badge">{{ $event->kategori }}</span>
                                    @endif

                                    <div class="event-date-badge">
                                        <div style="font-size:1.1rem;font-weight:900;">{{ $event->tanggal_event->format('d') }}</div>
                                        <div>{{ $event->tanggal_event->format('M') }}</div>
                                    </div>
                                </div>

                                <div class="event-body">
                                    <div class="event-title">{{ $event->nama_event }}</div>

                                    <div class="event-meta-row">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        <span>{{ Str::limit($event->lokasi, 35) }}</span>
                                    </div>
                                    <div class="event-meta-row">
                                        <i class="bi bi-calendar2-week-fill"></i>
                                        <span>{{ $event->tanggal_event->translatedFormat('l, d F Y') }}</span>
                                    </div>

                                    @if($event->kuota_tiket > 0)
                                        @php
                                            $sold = $event->ticketOrders->count();
                                            $pct  = min(100, $sold / max(1,$event->kuota_tiket) * 100);
                                        @endphp
                                        <div class="quota-bar-wrap mt-2">
                                            <small>
                                                <span>Kuota Tersisa</span>
                                                <span>{{ $event->kuota_tiket - $sold }} / {{ $event->kuota_tiket }}</span>
                                            </small>
                                            <div class="quota-bar">
                                                <div class="quota-bar-fill" style="width: {{ $pct }}%;"></div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="event-footer">
                                        <div class="event-price">
                                            @if($event->harga_tiket == 0)
                                                <span class="price-free"><i class="bi bi-gift-fill me-1"></i>GRATIS</span>
                                            @else
                                                Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}
                                            @endif
                                        </div>
                                        <span class="btn-event-detail">
                                            Pesan <i class="bi bi-arrow-right ms-1"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                @auth
                    <div class="text-center mt-5">
                        <a href="{{ route('peserta.events') }}" class="btn-hero-primary" style="display:inline-flex;">
                            <i class="bi bi-grid-3x3-gap"></i> Lihat Semua Event
                        </a>
                    </div>
                @else
                    <div class="text-center mt-5">
                        <a href="{{ route('register') }}" class="btn-hero-primary" style="display:inline-flex;">
                            <i class="bi bi-person-plus"></i> Daftar & Lihat Semua Event
                        </a>
                    </div>
                @endauth
            @else
                <div class="no-events-placeholder reveal">
                    <i class="bi bi-calendar-x" style="font-size:4rem; opacity:0.3;"></i>
                    <p class="mt-3 mb-0">Belum ada event mendatang. Pantau terus ya!</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ══ FEATURES SECTION ══ --}}
    <section class="features-section">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge" style="background:rgba(129,140,248,0.1);color:#a5b4fc;border-color:rgba(129,140,248,0.3);">⚡ Keunggulan Kami</div>
                <h2 class="section-title" style="color:white;">Mengapa Pilih TiketKu?</h2>
                <p class="section-sub" style="color:rgba(255,255,255,0.55);">Kami menghadirkan pengalaman pembelian tiket yang aman, cepat, dan mudah untuk semua kalangan.</p>
            </div>

            <div class="row g-4">
                @php
                    $features = [
                        ['icon'=>'bi-shield-check-fill','grad'=>'linear-gradient(135deg,#10b981,#059669)','title'=>'Pembayaran Aman','desc'=>'Transaksi dilindungi oleh Midtrans Payment Gateway berstandar PCI DSS. Data dan uang Anda selalu aman.'],
                        ['icon'=>'bi-qr-code-scan','grad'=>'linear-gradient(135deg,#4f46e5,#7c3aed)','title'=>'Tiket QR Digital','desc'=>'Setiap tiket dilengkapi QR Code unik untuk verifikasi instan di pintu masuk. Tidak ada tiket palsu.'],
                        ['icon'=>'bi-lightning-charge-fill','grad'=>'linear-gradient(135deg,#f59e0b,#ef4444)','title'=>'Proses Cepat','desc'=>'Dari pemilihan event hingga tiket di tangan hanya dalam hitungan menit. Efisien dan tidak ribet.'],
                        ['icon'=>'bi-person-badge-fill','grad'=>'linear-gradient(135deg,#ec4899,#8b5cf6)','title'=>'Manajemen Mudah','desc'=>'Panitia dapat memantau penjualan, memverifikasi pembayaran, dan scan peserta secara real-time.'],
                        ['icon'=>'bi-gift-fill','grad'=>'linear-gradient(135deg,#0ea5e9,#6366f1)','title'=>'Kode Voucher','desc'=>'Nikmati diskon menarik dengan kode voucher eksklusif yang dapat digunakan saat pembelian tiket.'],
                        ['icon'=>'bi-file-earmark-pdf-fill','grad'=>'linear-gradient(135deg,#14b8a6,#0ea5e9)','title'=>'E-Ticket PDF','desc'=>'Download e-ticket resmi dalam format PDF dengan QR Code dan informasi lengkap kapan saja.'],
                    ];
                @endphp

                @foreach($features as $i => $f)
                    <div class="col-sm-6 col-lg-4 reveal" style="transition-delay: {{ $i * 0.07 }}s;">
                        <div class="feature-card">
                            <div class="feature-icon" style="background: {{ $f['grad'] }};">
                                <i class="bi {{ $f['icon'] }}" style="color:white;"></i>
                            </div>
                            <div class="feature-title">{{ $f['title'] }}</div>
                            <div class="feature-desc">{{ $f['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══ HOW IT WORKS ══ --}}
    <section class="how-section">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-badge">🗺️ Cara Kerja</div>
                <h2 class="section-title">3 Langkah Mudah</h2>
                <p class="section-sub">Pesan tiket event favoritmu dengan proses yang sangat sederhana.</p>
            </div>

            <div class="row g-4 justify-content-center">
                @php
                    $steps = [
                        ['num'=>'1','icon'=>'bi-person-plus-fill','title'=>'Daftar Akun','desc'=>'Buat akun gratis hanya dengan email dan password. Proses registrasi hanya butuh 1 menit.'],
                        ['num'=>'2','icon'=>'bi-search','title'=>'Pilih Event','desc'=>'Jelajahi ratusan event menarik. Filter berdasarkan kategori, tanggal, atau lokasi pilihanmu.'],
                        ['num'=>'3','icon'=>'bi-ticket-perforated-fill','title'=>'Pesan & Nikmati','desc'=>'Bayar dengan aman, terima e-ticket via PDF, dan scan QR saat masuk event. Semudah itu!'],
                    ];
                @endphp
                @foreach($steps as $i => $step)
                    <div class="col-md-4 reveal" style="transition-delay: {{ $i * 0.1 }}s;">
                        <div class="step-card">
                            <div class="step-number">{{ $step['num'] }}</div>
                            <div class="step-title">{{ $step['title'] }}</div>
                            <div class="step-desc">{{ $step['desc'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══ CTA BANNER ══ --}}
    <section class="cta-section">
        <div class="container">
            <div class="cta-box reveal">
                <h2>Siap Temukan Event Seru?</h2>
                <p>Daftar sekarang dan dapatkan akses ke ribuan event pilihan di seluruh Indonesia.</p>
                @auth
                    <a href="{{ route('peserta.events') }}" class="btn-cta-white">
                        <i class="bi bi-grid-3x3-gap"></i> Jelajahi Event Sekarang
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-cta-white">
                        <i class="bi bi-rocket-takeoff"></i> Daftar Gratis Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </section>

    {{-- ══ FOOTER ══ --}}
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <a href="{{ route('home') }}" class="footer-brand">
                        <div class="brand-icon" style="width:32px;height:32px;font-size:0.9rem;">
                            <i class="bi bi-ticket-perforated-fill"></i>
                        </div>
                        TiketKu
                    </a>
                    <p style="max-width:300px;line-height:1.7;">Platform e-ticketing modern untuk semua jenis event. Aman, cepat, dan terpercaya.</p>
                </div>

                <div class="col-6 col-md-2">
                    <div style="color:rgba(255,255,255,0.7);font-weight:700;margin-bottom:1rem;">Navigasi</div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('login') }}">Masuk</a>
                        <a href="{{ route('register') }}">Daftar</a>
                    </div>
                </div>

                <div class="col-6 col-md-2">
                    <div style="color:rgba(255,255,255,0.7);font-weight:700;margin-bottom:1rem;">Akun</div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('password.request') }}">Lupa Password</a>
                        @auth
                            <a href="{{ route('peserta.history') }}">Riwayat Tiket</a>
                        @endauth
                    </div>
                </div>

                <div class="col-md-3">
                    <div style="color:rgba(255,255,255,0.7);font-weight:700;margin-bottom:1rem;">Kontak</div>
                    <div class="d-flex flex-column gap-2">
                        <span><i class="bi bi-envelope me-2"></i>techie@tiketku.id</span>
                        <span><i class="bi bi-telephone me-2"></i>+62 812-3456-7890</span>
                        <span><i class="bi bi-clock me-2"></i>Senin – Jumat, 09.00–17.00</span>
                    </div>
                </div>
            </div>

            <hr class="footer-divider">
            <div class="text-center" style="font-size:0.82rem;">
                &copy; {{ date('Y') }} TiketKu. Dibuat dengan ❤️ di Indonesia.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scroll reveal
        const revealEls = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        revealEls.forEach(el => observer.observe(el));

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('.navbar-custom');
            if (window.scrollY > 20) {
                nav.style.boxShadow = '0 4px 20px rgba(0,0,0,0.08)';
            } else {
                nav.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>
