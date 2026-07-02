<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Ticketing') | TixEvent</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #0f1535;
            --sidebar-width: 270px;
            --primary: #5e72e4;
            --primary-light: #825ee4;
            --accent: #2dce89;
            --danger: #f5365c;
            --warning: #fb6340;
            --info: #11cdef;
            --dark: #172b4d;
            --text-light: #8898aa;
            --body-bg: #f8f9fe;
            --card-shadow: 0 7px 14px rgba(50,50,93,.1), 0 3px 6px rgba(0,0,0,.08);
            --card-shadow-hover: 0 14px 28px rgba(50,50,93,.15), 0 6px 12px rgba(0,0,0,.1);
        }

        * { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: var(--body-bg);
            color: var(--dark);
            overflow-x: hidden;
            font-size: 0.9rem;
        }

        /* ═══════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1), width 0.3s;
            scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar { display: none; }

        /* Brand / Logo */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 20px 20px;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar-brand .brand-logo {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 15px rgba(94,114,228,0.4);
            flex-shrink: 0;
        }
        .sidebar-brand .brand-logo i { color: #fff; font-size: 1.2rem; }
        .sidebar-brand .brand-text { 
            color: #fff;
            font-size: 1.15rem; font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.3px;
        }
        .sidebar-brand .brand-text small {
            display: block;
            font-size: 0.68rem;
            font-weight: 500;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        /* User Card in Sidebar */
        .sidebar-user-card {
            margin: 16px 14px;
            background: rgba(255,255,255,0.06);
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-avatar {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), #825ee4);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; font-weight: 800; color: #fff;
            flex-shrink: 0;
        }
        .sidebar-user-info { overflow: hidden; }
        .sidebar-user-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.45);
            font-weight: 500;
        }

        /* Nav sections */
        .sidebar-section-label {
            padding: 14px 20px 6px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255,255,255,0.3);
        }

        /* Nav items */
        .sidebar-nav {
            list-style: none;
            padding: 4px 12px;
            margin: 0;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 2px;
            transition: all 0.2s ease;
            font-weight: 600;
            font-size: 0.88rem;
            position: relative;
        }
        .sidebar-link .nav-icon {
            width: 34px; height: 34px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            transition: all 0.2s;
            background: rgba(255,255,255,0.06);
        }
        .sidebar-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.08);
        }
        .sidebar-link:hover .nav-icon {
            background: rgba(94,114,228,0.2);
            color: var(--primary);
        }
        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(94,114,228,0.3), rgba(130,94,228,0.15));
            border: 1px solid rgba(94,114,228,0.2);
        }
        .sidebar-link.active .nav-icon {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff;
            box-shadow: 0 4px 12px rgba(94,114,228,0.4);
        }
        .sidebar-link.active::after {
            content: '';
            position: absolute;
            right: 14px;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--primary);
        }

        /* Sidebar footer */
        .sidebar-footer {
            margin-top: auto;
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        /* ═══════════════════════════════════════
           MAIN CONTENT
        ═══════════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s;
        }
        .wrapper-full { margin-left: 0 !important; }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 0 28px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 1px 0 rgba(0,0,0,0.06);
        }
        .topbar-left { display: flex; align-items: center; gap: 10px; }
        .topbar-page-title { 
            font-size: 1rem; font-weight: 700; color: var(--dark);
            margin: 0;
        }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .topbar-icon-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: #f4f5f7;
            border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: #6b7c93;
            font-size: 1rem;
            transition: all 0.2s;
            text-decoration: none;
            position: relative;
        }
        .topbar-icon-btn:hover { background: #eef0f5; color: var(--primary); }

        /* Notification Bell Badge */
        .notif-bell-wrap {
            position: relative;
            display: inline-flex;
        }
        .notif-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 18px;
            height: 18px;
            background: #f5365c;
            color: #fff;
            font-size: 0.65rem;
            font-weight: 800;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid #fff;
            line-height: 1;
            animation: badgePop 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }
        @keyframes badgePop {
            from { transform: scale(0); }
            to   { transform: scale(1); }
        }

        /* Notification Dropdown */
        .notif-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 320px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            border: 1px solid #e2e8f0;
            z-index: 9999;
            display: none;
            overflow: hidden;
        }
        .notif-dropdown.open { display: block; animation: dropIn 0.2s ease; }
        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .notif-dropdown-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .notif-item {
            padding: 14px 20px;
            border-bottom: 1px solid #f8fafc;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            text-decoration: none;
            transition: background 0.15s;
        }
        .notif-item:hover { background: #f8fafc; }
        .notif-item-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .notif-item-text { flex: 1; min-width: 0; }
        .notif-item-title { font-size: 0.82rem; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
        .notif-item-sub   { font-size: 0.75rem; color: #64748b; }
        .notif-empty { padding: 28px 20px; text-align: center; color: #94a3b8; font-size: 0.85rem; }
        .notif-footer { padding: 12px 20px; border-top: 1px solid #f1f5f9; text-align: center; }
        .notif-footer a { font-size: 0.82rem; font-weight: 700; color: #5e72e4; text-decoration: none; }

        .topbar-user {
            display: flex; align-items: center; gap: 10px;
            background: #f4f5f7;
            border-radius: 12px;
            padding: 6px 14px 6px 6px;
            cursor: pointer;
        }
        .topbar-user-avatar {
            width: 30px; height: 30px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 800; color: #fff;
        }
        .topbar-user-name { font-size: 0.82rem; font-weight: 700; color: var(--dark); }

        /* Mobile topbar */
        .topbar-mobile {
            display: none;
            background: #fff;
            padding: 14px 20px;
            box-shadow: 0 1px 0 rgba(0,0,0,0.06);
            justify-content: space-between;
            align-items: center;
            position: sticky; top: 0; z-index: 1020;
        }

        /* ═══════════════════════════════════════
           CONTENT AREA
        ═══════════════════════════════════════ */
        .content-area {
            padding: 28px;
            flex-grow: 1;
        }

        /* ═══════════════════════════════════════
           COMPONENTS
        ═══════════════════════════════════════ */

        /* Stat Cards */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: var(--card-shadow);
            transition: all 0.25s ease;
            border: 1px solid rgba(0,0,0,0.04);
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-shadow-hover);
        }
        .stat-card .stat-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .stat-card .stat-label {
            font-size: 0.75rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.8px;
            color: var(--text-light); margin-bottom: 4px;
        }
        .stat-card .stat-value {
            font-size: 1.6rem; font-weight: 800;
            color: var(--dark); line-height: 1;
        }
        .stat-card .stat-change {
            font-size: 0.78rem; font-weight: 600; margin-top: 4px;
        }

        /* Generic Card */
        .card-modern {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(0,0,0,0.04);
            overflow: hidden;
        }
        .card-modern-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f0f2f5;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-modern-header h5 {
            font-size: 0.95rem; font-weight: 700; color: var(--dark);
            margin: 0;
        }
        .card-modern-body { padding: 24px; }

        /* Table */
        .table-modern { width: 100%; border-collapse: collapse; }
        .table-modern thead th {
            background: #f8f9fe;
            color: var(--text-light);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 13px 18px;
            border-bottom: 1px solid #eef0f5;
        }
        .table-modern tbody td {
            padding: 14px 18px;
            font-size: 0.88rem;
            color: var(--dark);
            border-bottom: 1px solid #f5f6fa;
            vertical-align: middle;
        }
        .table-modern tbody tr:last-child td { border-bottom: none; }
        .table-modern tbody tr:hover td { background: #f8f9fe; }

        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            color: #fff !important;
            font-weight: 700;
            padding: 10px 22px;
            border-radius: 10px;
            transition: all 0.25s;
            font-size: 0.88rem;
            display: inline-flex; align-items: center; gap: 7px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(94,114,228,0.35);
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(94,114,228,0.45);
            color: #fff !important;
        }
        .btn-secondary-custom {
            background: #f4f5f7;
            border: none;
            color: var(--dark) !important;
            font-weight: 700;
            padding: 10px 22px;
            border-radius: 10px;
            transition: all 0.25s;
            font-size: 0.88rem;
            display: inline-flex; align-items: center; gap: 7px;
            text-decoration: none;
        }
        .btn-secondary-custom:hover { background: #eef0f5; }

        /* Badges */
        .badge-success { background: #d4f4e7; color: #0a7a4e; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; }
        .badge-warning { background: #fde8d8; color: #b84a16; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; }
        .badge-danger  { background: #fde3e8; color: #991b2e; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; }
        .badge-info    { background: #d8f5fb; color: #0c6b85; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; }
        .badge-primary { background: #e8ebfc; color: #3749b8; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; }

        /* Form */
        .form-control, .form-select {
            border: 1.5px solid #e8ecf4;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.88rem;
            transition: all 0.2s;
            background: #fff;
            color: var(--dark);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(94,114,228,0.12);
            outline: none;
        }
        .form-label { font-size: 0.82rem; font-weight: 700; color: var(--dark); margin-bottom: 7px; }

        /* Alerts */
        .alert-custom-success {
            background: #d4f4e7; border: 1px solid #a3e4c4;
            color: #0a5c3a; border-radius: 12px;
            padding: 14px 18px;
        }
        .alert-custom-error {
            background: #fde3e8; border: 1px solid #f9b4be;
            color: #7d1124; border-radius: 12px;
            padding: 14px 18px;
        }
        .alert-custom-info {
            background: #e3edfb; border: 1px solid #b3ccf5;
            color: #1a3f7a; border-radius: 12px;
            padding: 14px 18px;
        }

        /* Guest Navbar */
        .guest-navbar {
            background: #fff;
            padding: 0 28px;
            height: 68px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 1px 0 rgba(0,0,0,0.06);
            position: sticky; top: 0; z-index: 1020;
        }

        /* Sidebar backdrop for mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,21,53,0.6);
            backdrop-filter: blur(4px);
            z-index: 1030;
        }
        .sidebar-backdrop.show { display: block; }

        /* ═══════════════════════════════════════
           RESPONSIVE
        ═══════════════════════════════════════ */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .topbar { display: none; }
            .topbar-mobile { display: flex; }
            .content-area { padding: 18px; }
        }

        /* Modal animation */
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.85) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        @yield('styles')
    </style>
    @yield('extra_styles')
</head>
<body>

@auth
    <!-- BACKDROP MOBILE -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <!-- ═══ SIDEBAR ═══ -->
    <aside class="sidebar" id="sidebarMenu">
        <!-- Logo -->
        <a href="{{ Auth::user()->isPanitia() ? route('panitia.dashboard') : route('peserta.dashboard') }}" class="sidebar-brand">
            <div class="brand-logo">
                <i class="bi bi-ticket-perforated-fill"></i>
            </div>
            <div class="brand-text">
                TixEvent
                <small>Management System</small>
            </div>
        </a>

        <!-- User Card -->
        <div class="sidebar-user-card">
            <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                <div class="sidebar-user-role">
                    @if(Auth::user()->isPanitia())
                        <i class="bi bi-shield-check me-1"></i>Panitia
                    @else
                        <i class="bi bi-person-check me-1"></i>Peserta
                    @endif
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <div class="sidebar-section-label">Menu Utama</div>
        <ul class="sidebar-nav">
            @if(Auth::user()->isPanitia())
                <li>
                    <a href="{{ route('panitia.dashboard') }}" class="sidebar-link {{ request()->routeIs('panitia.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-grid-fill"></i></span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('panitia.events.index') }}" class="sidebar-link {{ request()->routeIs('panitia.events.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-calendar-event-fill"></i></span>
                        Kelola Event
                    </a>
                </li>
                <li>
                    <a href="{{ route('panitia.tickets.index') }}" class="sidebar-link {{ request()->routeIs('panitia.tickets.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-ticket-detailed-fill"></i></span>
                        Verifikasi Tiket
                    </a>
                </li>
                <li>
                    <a href="{{ route('panitia.scan.index') }}" class="sidebar-link {{ request()->routeIs('panitia.scan.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-qr-code-scan"></i></span>
                        Scanner Tiket
                    </a>
                </li>
                <li>
                    <a href="{{ route('panitia.vouchers.index') }}" class="sidebar-link {{ request()->routeIs('panitia.vouchers.*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-tag-fill"></i></span>
                        Kelola Voucher
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('peserta.dashboard') }}" class="sidebar-link {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-house-door-fill"></i></span>
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('peserta.events') }}" class="sidebar-link {{ request()->routeIs('peserta.events*') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-compass-fill"></i></span>
                        Jelajah Event
                    </a>
                </li>
                <li>
                    <a href="{{ route('peserta.history') }}" class="sidebar-link {{ request()->routeIs('peserta.history') ? 'active' : '' }}">
                        <span class="nav-icon"><i class="bi bi-receipt-cutoff"></i></span>
                        Tiket Saya
                    </a>
                </li>
            @endif
        </ul>

        <!-- Account Section -->
        <div class="sidebar-section-label mt-2">Akun</div>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('profile.index') }}" class="sidebar-link {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-person-circle"></i></span>
                    Profil Saya
                </a>
            </li>
        </ul>

        <!-- Footer -->
        <div class="sidebar-footer">
            <!-- Tombol Keluar — trigger modal, bukan langsung submit -->
            <button type="button" onclick="showLogoutModal()"
                class="sidebar-link w-100 text-start border-0 bg-transparent"
                style="color: rgba(255,255,255,0.45) !important; cursor:pointer;">
                <span class="nav-icon" style="background: rgba(245,54,92,0.15);">
                    <i class="bi bi-box-arrow-right" style="color: #f5365c;"></i>
                </span>
                Keluar
            </button>
            <!-- Form logout tersembunyi -->
            <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </aside>
@endauth

<!-- ═══ MAIN WRAPPER ═══ -->
<div class="main-wrapper {{ !Auth::check() ? 'wrapper-full' : '' }}">

    @auth
        <!-- Topbar Desktop -->
        <header class="topbar">
            <div class="topbar-left">
                <div style="font-size: 1.4rem; line-height: 1;">
                    <span style="font-weight: 800; color: var(--dark);">@yield('title', 'Dashboard')</span>
                </div>
            </div>
            <div class="topbar-right">
                @php
                    if (Auth::user()->isPanitia()) {
                        $notifCount = \App\Models\TicketOrder::where('status_pembayaran', 'Menunggu Konfirmasi')->count();
                        $notifLabel = 'Menunggu Verifikasi';
                        $notifLink  = route('panitia.tickets.index');
                        $notifIcon  = 'bi-clock-history';
                        $notifColor = '#0ea5e9';
                        $notifBg    = '#e0f2fe';
                    } else {
                        $notifCount = \App\Models\TicketOrder::where('user_id', Auth::id())
                            ->where('status_pembayaran', 'Belum Bayar')->count();
                        $notifLabel = 'Belum Bayar';
                        $notifLink  = route('peserta.history');
                        $notifIcon  = 'bi-wallet2';
                        $notifColor = '#f59e0b';
                        $notifBg    = '#fef3c7';
                    }
                @endphp

                {{-- Bell Icon + Dropdown --}}
                <div class="notif-bell-wrap" id="notifBellWrap">
                    <button class="topbar-icon-btn" id="notifBellBtn"
                            onclick="toggleNotifDropdown()"
                            title="Notifikasi">
                        <i class="bi bi-bell-fill"></i>
                    </button>
                    @if($notifCount > 0)
                        <span class="notif-badge">{{ $notifCount > 9 ? '9+' : $notifCount }}</span>
                    @endif

                    {{-- Dropdown Notifikasi --}}
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dropdown-header">
                            <span><i class="bi bi-bell-fill me-2" style="color:#5e72e4;"></i>Notifikasi</span>
                            @if($notifCount > 0)
                                <span style="background:#eef2ff; color:#4f46e5; font-size:0.72rem; font-weight:800; padding:2px 8px; border-radius:999px;">{{ $notifCount }}</span>
                            @endif
                        </div>

                        @if($notifCount > 0)
                            <a href="{{ $notifLink }}" class="notif-item">
                                <div class="notif-item-icon" style="background:{{ $notifBg }}; color:{{ $notifColor }};">
                                    <i class="bi {{ $notifIcon }}"></i>
                                </div>
                                <div class="notif-item-text">
                                    <div class="notif-item-title">
                                        @if(Auth::user()->isPanitia())
                                            {{ $notifCount }} pesanan menunggu verifikasi
                                        @else
                                            {{ $notifCount }} pesanan belum dibayar
                                        @endif
                                    </div>
                                    <div class="notif-item-sub">
                                        @if(Auth::user()->isPanitia())
                                            Klik untuk melihat dan memverifikasi
                                        @else
                                            Segera selesaikan pembayaran Anda
                                        @endif
                                    </div>
                                </div>
                                <i class="bi bi-chevron-right" style="color:#cbd5e1; margin-top:4px; font-size:0.75rem;"></i>
                            </a>
                        @else
                            <div class="notif-empty">
                                <i class="bi bi-check-circle-fill" style="font-size:2rem; color:#d1fae5; display:block; margin-bottom:8px;"></i>
                                Tidak ada notifikasi baru
                            </div>
                        @endif

                        <div class="notif-footer">
                            <a href="{{ $notifLink }}">
                                @if(Auth::user()->isPanitia())
                                    Lihat Semua Tiket →
                                @else
                                    Lihat Riwayat Tiket →
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                <div class="topbar-user" style="text-decoration:none;">
                    <div class="topbar-user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <span class="topbar-user-name">{{ Auth::user()->name }}</span>
                    <i class="bi bi-chevron-down" style="font-size:0.7rem; color:#8898aa;"></i>
                </div>
            </div>
        </header>

        <!-- Topbar Mobile -->
        <div class="topbar-mobile sticky-top">
            <div class="d-flex align-items-center gap-2">
                <div style="width:32px;height:32px;background:linear-gradient(135deg,#5e72e4,#825ee4);border-radius:9px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-ticket-perforated-fill text-white" style="font-size:0.9rem;"></i>
                </div>
                <span style="font-weight:800;color:#172b4d;font-size:1rem;">TixEvent</span>
            </div>
            <button class="topbar-icon-btn" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
        </div>

    @else
        <!-- Guest Navbar -->
        <nav class="guest-navbar">
            <a href="/" class="d-flex align-items-center gap-3 text-decoration-none">
                <div style="width:38px;height:38px;background:linear-gradient(135deg,#5e72e4,#825ee4);border-radius:10px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(94,114,228,.4);">
                    <i class="bi bi-ticket-perforated-fill text-white" style="font-size:1rem;"></i>
                </div>
                <div>
                    <div style="font-size:1.05rem;font-weight:800;color:#172b4d;line-height:1;">TixEvent</div>
                    <div style="font-size:0.65rem;color:#8898aa;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;">Management System</div>
                </div>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('register') }}" class="btn-secondary-custom" style="padding:8px 18px;border-radius:9px;font-size:0.85rem;">Daftar</a>
                <a href="{{ route('login') }}" class="btn-primary-custom" style="padding:9px 20px;">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            </div>
        </nav>
    @endauth

    <!-- FLASH MESSAGES -->
    <div style="padding: 0 28px;">
        @if(session('success'))
            <div class="alert-custom-success d-flex align-items-center gap-3 mt-4 mb-0 alert alert-dismissible fade show" role="alert" style="background:#d4f4e7;border:1px solid #a3e4c4;color:#0a5c3a;border-radius:12px;padding:14px 18px;">
                <i class="bi bi-check-circle-fill fs-5" style="color:#0a7a4e;flex-shrink:0;"></i>
                <div><strong>Berhasil!</strong> {{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="d-flex align-items-center gap-3 mt-4 mb-0 alert alert-dismissible fade show" role="alert" style="background:#fde3e8;border:1px solid #f9b4be;color:#7d1124;border-radius:12px;padding:14px 18px;">
                <i class="bi bi-exclamation-triangle-fill fs-5" style="color:#f5365c;flex-shrink:0;"></i>
                <div><strong>Gagal!</strong> {{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="d-flex align-items-center gap-3 mt-4 mb-0 alert alert-dismissible fade show" role="alert" style="background:#e3edfb;border:1px solid #b3ccf5;color:#1a3f7a;border-radius:12px;padding:14px 18px;">
                <i class="bi bi-info-circle-fill fs-5" style="color:#5e72e4;flex-shrink:0;"></i>
                <div><strong>Info!</strong> {{ session('info') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- MAIN CONTENT -->
    <main class="content-area">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer style="padding:16px 28px;border-top:1px solid #eef0f5;background:#fff;margin-top:auto;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <p class="mb-0" style="font-size:0.8rem;color:#8898aa;font-weight:600;">
                &copy; {{ date('Y') }} <strong style="color:#172b4d;">TixEvent</strong> — Sistem Manajemen Tiket Event
            </p>
            <p class="mb-0" style="font-size:0.8rem;color:#8898aa;">Built with <i class="bi bi-heart-fill" style="color:#f5365c;font-size:0.7rem;"></i> Laravel</p>
        </div>
    </footer>
</div>

@auth
<!-- ═══ LOGOUT CONFIRMATION MODAL ═══ -->
<div id="logoutModal" style="
    display: none;
    position: fixed; inset: 0; z-index: 9999;
    align-items: center; justify-content: center;
    ">
    <!-- Backdrop blur -->
    <div onclick="hideLogoutModal()" style="
        position: absolute; inset: 0;
        background: rgba(15,21,53,0.55);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        "></div>

    <!-- Modal Card -->
    <div style="
        position: relative; z-index: 1;
        background: #fff;
        border-radius: 20px;
        padding: 36px 32px;
        max-width: 380px; width: 90%;
        text-align: center;
        box-shadow: 0 24px 60px rgba(0,0,0,0.2);
        animation: modalIn 0.25s cubic-bezier(0.34,1.56,0.64,1);
        ">

        <!-- Icon -->
        <div style="
            width: 68px; height: 68px;
            background: #fde3e8;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            ">
            <i class="bi bi-box-arrow-right" style="font-size: 1.8rem; color: #f5365c;"></i>
        </div>

        <!-- Title -->
        <h5 style="font-size:1.15rem; font-weight:800; color:#172b4d; margin-bottom:8px;">
            Yakin ingin keluar?
        </h5>
        <p style="font-size:0.88rem; color:#8898aa; margin-bottom:28px; line-height:1.6;">
            Kamu akan keluar dari akun <strong style="color:#172b4d;">{{ Auth::user()->name }}</strong>.<br>
            Pastikan semua pekerjaan sudah tersimpan.
        </p>

        <!-- Buttons -->
        <div class="d-flex gap-3">
            <button onclick="hideLogoutModal()" style="
                flex:1; padding:11px 16px;
                border-radius:10px; border: 1.5px solid #eef0f5;
                background:#f8f9fe; color:#8898aa;
                font-size:0.88rem; font-weight:700;
                cursor:pointer; transition:all 0.2s;
                " onmouseover="this.style.borderColor='#c0c8d8'" onmouseout="this.style.borderColor='#eef0f5'">
                <i class="bi bi-x-lg me-1"></i> Batal
            </button>
            <button onclick="document.getElementById('logoutForm').submit()" style="
                flex:1; padding:11px 16px;
                border-radius:10px; border: none;
                background: linear-gradient(135deg, #f5365c, #d01543);
                color:#fff; font-size:0.88rem; font-weight:700;
                cursor:pointer; transition:all 0.2s;
                box-shadow: 0 4px 12px rgba(245,54,92,0.35);
                " onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 18px rgba(245,54,92,0.45)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 12px rgba(245,54,92,0.35)'">
                <i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar
            </button>
        </div>
    </div>
</div>
@endauth

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebarMenu').classList.toggle('show');
        document.getElementById('sidebarBackdrop').classList.toggle('show');
    }

    function showLogoutModal() {
        const modal = document.getElementById('logoutModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function hideLogoutModal() {
        const modal = document.getElementById('logoutModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    // Tutup modal jika tekan Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideLogoutModal();
            closeNotifDropdown();
        }
    });

    // ── Notification Dropdown ──
    function toggleNotifDropdown() {
        const dropdown = document.getElementById('notifDropdown');
        if (dropdown) {
            dropdown.classList.toggle('open');
        }
    }

    function closeNotifDropdown() {
        const dropdown = document.getElementById('notifDropdown');
        if (dropdown) dropdown.classList.remove('open');
    }

    // Tutup notif dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('notifBellWrap');
        if (wrap && !wrap.contains(e.target)) {
            closeNotifDropdown();
        }
    });
</script>

@yield('scripts')
</body>
</html>