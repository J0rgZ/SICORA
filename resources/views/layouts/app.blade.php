<!DOCTYPE html>
<html lang="es"
      x-data="{ darkMode: localStorage.getItem('darkMode')==='1' }"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICORA — @yield('title', 'Panel')</title>
 
    <!-- Google Fonts: DM Sans + DM Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
 
    <!-- Vite (Tailwind + JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
 
    <!-- SICORA Shared Design System -->
    <link rel="stylesheet" href="{{ asset('css/sicora.css') }}">
 
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
 
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
 
    <style>
        /* ========================================
           DESIGN TOKENS & RESET
        ======================================== */
        :root {
            --red:       #C0152A;
            --red-light: #e8192f;
            --red-dim:   rgba(192, 21, 42, 0.12);
            --red-glow:  rgba(192, 21, 42, 0.25);
 
            --sidebar-w:      260px;
            --sidebar-w-sm:    64px;
            --header-h:        60px;
 
            --radius-sm:  8px;
            --radius:    12px;
            --radius-lg: 18px;
            --radius-xl: 24px;
 
            --trans: 0.22s cubic-bezier(.4,0,.2,1);
        }
 
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
        body {
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            background: #f0f2f5;
            color: #1a1d23;
            height: 100dvh;
            overflow: hidden;
            display: flex;
        }
 
        /* ========================================
           DARK MODE TOKENS
        ======================================== */
        .dark body, body.dark {
            background: #0e1117;
            color: #e2e5ec;
        }
 
        /* ========================================
           SCROLLBAR
        ======================================== */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 99px; }
        .dark ::-webkit-scrollbar-thumb { background: #374151; }
 
        /* ========================================
           LAYOUT SHELL
        ======================================== */
        .layout-shell {
            display: flex;
            width: 100%;
            height: 100dvh;
            overflow: hidden;
        }
 
        /* ========================================
           SIDEBAR
        ======================================== */
        .sidebar {
            width: var(--sidebar-w);
            height: 100%;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border-right: 1px solid rgba(0,0,0,.07);
            transition: width var(--trans), transform var(--trans);
            position: relative;
            z-index: 40;
            overflow: hidden;
        }
        .dark .sidebar {
            background: #141720;
            border-right-color: rgba(255,255,255,.06);
        }
 
        /* Collapsed state */
        .sidebar.collapsed { width: var(--sidebar-w-sm); }
 
        /* Mobile: drawer overlay */
        @media (max-width: 767px) {
            .sidebar {
                position: fixed;
                left: 0; top: 0; bottom: 0;
                transform: translateX(0);
                box-shadow: 4px 0 24px rgba(0,0,0,.12);
            }
            .sidebar.collapsed {
                width: var(--sidebar-w);
                transform: translateX(calc(-1 * var(--sidebar-w)));
            }
            .sidebar-backdrop {
                display: block;
            }
        }
 
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            backdrop-filter: blur(3px);
            z-index: 39;
        }
 
        /* ---- Logo zone ---- */
        .sidebar-logo {
            height: var(--header-h);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 18px;
            border-bottom: 1px solid rgba(0,0,0,.06);
            flex-shrink: 0;
            overflow: hidden;
            white-space: nowrap;
        }
        .dark .sidebar-logo { border-bottom-color: rgba(255,255,255,.06); }
 
        .sidebar-logo img {
            height: 32px;
            width: 32px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .sidebar-logo .brand-text {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: -.3px;
            color: #1a1d23;
            transition: opacity var(--trans);
        }
        .dark .sidebar-logo .brand-text { color: #e2e5ec; }
        .sidebar-logo .brand-sub {
            font-size: 10px;
            font-weight: 500;
            color: var(--red);
            letter-spacing: .5px;
            text-transform: uppercase;
            display: block;
            line-height: 1;
        }
 
        /* ---- Nav ---- */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 14px 10px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
 
        .nav-section-label {
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #9ca3af;
            padding: 10px 10px 4px;
            white-space: nowrap;
            overflow: hidden;
            transition: opacity var(--trans);
        }
        .dark .nav-section-label { color: #4b5563; }
 
        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 12px;
            border-radius: var(--radius);
            color: #5a6072;
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: background var(--trans), color var(--trans), transform 0.15s ease;
            position: relative;
            white-space: nowrap;
            overflow: hidden;
            cursor: pointer;
        }
        .dark .nav-item { color: #8b93a7; }
 
        .nav-item:hover {
            background: rgba(192,21,42,.07);
            color: var(--red);
            transform: translateX(2px);
        }
        .dark .nav-item:hover { background: rgba(192,21,42,.12); }
 
        .nav-item.active {
            background: var(--red);
            color: #fff;
            box-shadow: 0 4px 14px var(--red-glow);
        }
        .nav-item.active i { color: #fff !important; }
 
        .nav-item i {
            font-size: 18px;
            flex-shrink: 0;
            width: 22px;
            text-align: center;
            transition: color var(--trans);
        }
        .nav-item span {
            transition: opacity var(--trans), width var(--trans);
        }
 
        /* Indicator dot for active in collapsed */
        .nav-item.active::after {
            content: '';
            position: absolute;
            right: 8px;
            width: 5px; height: 5px;
            background: #fff;
            border-radius: 50%;
            opacity: 0;
            transition: opacity var(--trans);
        }
 
        /* Badge */
        .nav-badge {
            margin-left: auto;
            background: var(--red-dim);
            color: var(--red);
            font-size: 10px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 99px;
            flex-shrink: 0;
            font-family: 'DM Mono', monospace;
        }
        .nav-item.active .nav-badge {
            background: rgba(255,255,255,.25);
            color: #fff;
        }
 
        /* ---- Sidebar footer / toggle ---- */
        .sidebar-footer {
            padding: 12px 10px;
            border-top: 1px solid rgba(0,0,0,.06);
            flex-shrink: 0;
        }
        .dark .sidebar-footer { border-top-color: rgba(255,255,255,.06); }
 
        .sidebar-toggle-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 8px;
            border-radius: var(--radius);
            border: none;
            background: rgba(0,0,0,.04);
            color: #9ca3af;
            cursor: pointer;
            transition: background var(--trans), color var(--trans);
        }
        .dark .sidebar-toggle-btn { background: rgba(255,255,255,.05); color: #4b5563; }
        .sidebar-toggle-btn:hover {
            background: var(--red-dim);
            color: var(--red);
        }
        .sidebar-toggle-btn i { font-size: 18px; }
 
        /* ---- Avatar card in sidebar footer ---- */
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius);
            margin-bottom: 6px;
            background: rgba(0,0,0,.03);
            overflow: hidden;
            white-space: nowrap;
        }
        .dark .sidebar-user { background: rgba(255,255,255,.04); }
 
        .sidebar-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--red);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            letter-spacing: .5px;
        }
        .sidebar-user-info { min-width: 0; }
        .sidebar-user-name {
            font-size: 12.5px;
            font-weight: 600;
            color: #1a1d23;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dark .sidebar-user-name { color: #e2e5ec; }
        .sidebar-user-role {
            font-size: 10px;
            font-weight: 600;
            color: var(--red);
            text-transform: uppercase;
            letter-spacing: .5px;
        }
 
        /* ========================================
           COLLAPSED SIDEBAR ADJUSTMENTS
        ======================================== */
        .sidebar.collapsed .brand-text,
        .sidebar.collapsed .brand-sub,
        .sidebar.collapsed .nav-section-label,
        .sidebar.collapsed .nav-item span,
        .sidebar.collapsed .nav-badge,
        .sidebar.collapsed .sidebar-user-info {
            opacity: 0;
            width: 0;
            pointer-events: none;
        }
        .sidebar.collapsed .nav-item {
            justify-content: center;
            padding: 9px 0;
        }
        .sidebar.collapsed .nav-item.active::after { opacity: 1; }
        .sidebar.collapsed .sidebar-user {
            justify-content: center;
            padding: 10px 0;
            gap: 0;
        }
 
        /* ========================================
           MAIN AREA
        ======================================== */
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            min-width: 0;
        }
 
        /* ========================================
           TOPBAR
        ======================================== */
        .topbar {
            height: var(--header-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px 0 20px;
            background: #fff;
            border-bottom: 1px solid rgba(0,0,0,.07);
            flex-shrink: 0;
            gap: 12px;
            z-index: 30;
        }
        .dark .topbar {
            background: #141720;
            border-bottom-color: rgba(255,255,255,.06);
        }
 
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .topbar-right { display: flex; align-items: center; gap: 8px; }
 
        /* Mobile hamburger */
        .mobile-menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px; height: 36px;
            border-radius: var(--radius-sm);
            border: none;
            background: transparent;
            color: #5a6072;
            cursor: pointer;
            transition: background var(--trans), color var(--trans);
        }
        .dark .mobile-menu-btn { color: #8b93a7; }
        .mobile-menu-btn:hover { background: var(--red-dim); color: var(--red); }
        .mobile-menu-btn i { font-size: 22px; }
 
        @media (max-width: 767px) {
            .mobile-menu-btn { display: flex; }
        }
 
        /* Breadcrumb / page title in topbar */
        .topbar-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14.5px;
            font-weight: 600;
            color: #1a1d23;
        }
        .dark .topbar-title { color: #e2e5ec; }
        .topbar-title .dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--red);
            display: inline-block;
        }
 
        /* ---- Topbar action buttons ---- */
        .topbar-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px; height: 36px;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(0,0,0,.08);
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            transition: all var(--trans);
            position: relative;
        }
        .dark .topbar-btn {
            border-color: rgba(255,255,255,.08);
            color: #6b7280;
        }
        .topbar-btn:hover {
            background: var(--red-dim);
            color: var(--red);
            border-color: var(--red-dim);
        }
        .topbar-btn i { font-size: 18px; }
 
        /* Notification badge */
        .topbar-btn .notif-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--red);
            border: 2px solid #fff;
        }
        .dark .topbar-btn .notif-dot { border-color: #141720; }
 
        /* ---- Avatar dropdown ---- */
        .avatar-btn {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--red);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            border: none;
            cursor: pointer;
            letter-spacing: .5px;
            transition: box-shadow var(--trans), transform var(--trans);
        }
        .avatar-btn:hover {
            box-shadow: 0 0 0 3px var(--red-glow);
            transform: scale(1.05);
        }
 
        .dropdown-panel {
            position: absolute;
            right: 0; top: calc(100% + 10px);
            width: 220px;
            background: #fff;
            border: 1px solid rgba(0,0,0,.08);
            border-radius: var(--radius-lg);
            box-shadow: 0 16px 48px rgba(0,0,0,.12), 0 4px 16px rgba(0,0,0,.06);
            overflow: hidden;
            z-index: 100;
        }
        .dark .dropdown-panel {
            background: #1c2130;
            border-color: rgba(255,255,255,.08);
            box-shadow: 0 16px 48px rgba(0,0,0,.4);
        }
 
        .dropdown-header {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(0,0,0,.06);
        }
        .dark .dropdown-header { border-bottom-color: rgba(255,255,255,.06); }
        .dropdown-header p:first-child {
            font-size: 13.5px; font-weight: 700; color: #1a1d23;
        }
        .dark .dropdown-header p:first-child { color: #e2e5ec; }
        .dropdown-header p:last-child {
            font-size: 11px; font-weight: 600;
            color: var(--red); text-transform: uppercase; letter-spacing: .5px;
            margin-top: 2px;
        }
 
        .dropdown-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 16px;
            font-size: 13px; font-weight: 500;
            color: #4b5563; text-decoration: none;
            transition: background var(--trans), color var(--trans);
            border: none; background: none; width: 100%; cursor: pointer;
            text-align: left;
        }
        .dark .dropdown-item { color: #8b93a7; }
        .dropdown-item:hover { background: rgba(0,0,0,.04); color: #1a1d23; }
        .dark .dropdown-item:hover { background: rgba(255,255,255,.05); color: #e2e5ec; }
        .dropdown-item i { font-size: 16px; color: #9ca3af; }
 
        .dropdown-item.danger { color: #dc2626; }
        .dropdown-item.danger:hover { background: rgba(220,38,38,.07); color: #dc2626; }
        .dropdown-item.danger i { color: #dc2626; }
 
        .dropdown-divider {
            height: 1px;
            background: rgba(0,0,0,.06);
            margin: 4px 0;
        }
        .dark .dropdown-divider { background: rgba(255,255,255,.06); }
 
        /* ---- User info on topbar (desktop only) ---- */
        .topbar-user-info {
            text-align: right;
            line-height: 1.2;
        }
        .topbar-user-info .name {
            font-size: 13px; font-weight: 600; color: #1a1d23;
        }
        .dark .topbar-user-info .name { color: #e2e5ec; }
        .topbar-user-info .role {
            font-size: 10.5px; font-weight: 600;
            color: var(--red); text-transform: uppercase; letter-spacing: .5px;
        }
 
        @media (max-width: 640px) {
            .topbar-user-info { display: none; }
        }
 
        /* ========================================
           PAGE CONTENT AREA
        ======================================== */
        .page-content {
            flex: 1;
            overflow-x: hidden;
            overflow-y: auto;
            padding: 24px;
            background: #f0f2f5;
            transition: background var(--trans);
        }
        .dark .page-content { background: #0e1117; }
 
        @media (max-width: 640px) {
            .page-content { padding: 16px; }
        }
 
        /* ========================================
           FLASH MESSAGES
        ======================================== */
        .flash-container {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
 
        .flash {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: var(--radius);
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
        }
        .flash::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
        }
 
        .flash-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }
        .flash-success::before { background: #22c55e; }
        .dark .flash-success { background: rgba(34,197,94,.08); border-color: rgba(34,197,94,.2); }
 
        .flash-error {
            background: #fff5f5;
            border-color: #fecaca;
        }
        .flash-error::before { background: var(--red); }
        .dark .flash-error { background: rgba(192,21,42,.08); border-color: rgba(192,21,42,.2); }
 
        .flash-warning {
            background: #fffbeb;
            border-color: #fde68a;
        }
        .flash-warning::before { background: #f59e0b; }
        .dark .flash-warning { background: rgba(245,158,11,.08); border-color: rgba(245,158,11,.2); }
 
        .flash-icon {
            width: 34px; height: 34px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 18px;
        }
        .flash-success .flash-icon { background: #dcfce7; color: #16a34a; }
        .dark .flash-success .flash-icon { background: rgba(34,197,94,.15); color: #4ade80; }
        .flash-error .flash-icon { background: #fee2e2; color: var(--red); }
        .dark .flash-error .flash-icon { background: rgba(192,21,42,.2); }
        .flash-warning .flash-icon { background: #fef3c7; color: #d97706; }
        .dark .flash-warning .flash-icon { background: rgba(245,158,11,.15); color: #fbbf24; }
 
        .flash-body { flex: 1; min-width: 0; }
        .flash-title {
            font-size: 13px; font-weight: 700; margin-bottom: 2px;
        }
        .flash-success .flash-title { color: #15803d; }
        .dark .flash-success .flash-title { color: #4ade80; }
        .flash-error .flash-title { color: #991b1b; }
        .dark .flash-error .flash-title { color: #fca5a5; }
        .flash-warning .flash-title { color: #92400e; }
        .dark .flash-warning .flash-title { color: #fcd34d; }
 
        .flash-msg {
            font-size: 12.5px; font-weight: 400;
        }
        .flash-success .flash-msg { color: #166534; }
        .dark .flash-success .flash-msg { color: #86efac; }
        .flash-error .flash-msg { color: #7f1d1d; }
        .dark .flash-error .flash-msg { color: #fca5a5; }
        .flash-warning .flash-msg { color: #78350f; }
        .dark .flash-warning .flash-msg { color: #fde68a; }
 
        .flash-close {
            background: none; border: none; cursor: pointer;
            padding: 4px; border-radius: 6px;
            color: #9ca3af; flex-shrink: 0;
            transition: color var(--trans);
        }
        .flash-close:hover { color: #374151; }
        .dark .flash-close:hover { color: #e2e5ec; }
        .flash-close i { font-size: 16px; }
 
        /* ========================================
           UTILITIES
        ======================================== */
        [x-cloak] { display: none !important; }
 
        /* Smooth width animation for sidebar text */
        .sidebar-text-clip {
            overflow: hidden;
            transition: max-width var(--trans), opacity var(--trans);
            max-width: 180px;
        }
        .sidebar.collapsed .sidebar-text-clip {
            max-width: 0;
            opacity: 0;
        }
 
        /* ---- Tooltip for collapsed nav ---- */
        .nav-item .nav-tooltip {
            display: none;
            position: absolute;
            left: calc(100% + 10px);
            top: 50%; transform: translateY(-50%);
            background: #1a1d23;
            color: #fff;
            font-size: 11.5px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: var(--radius-sm);
            white-space: nowrap;
            pointer-events: none;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0,0,0,.2);
        }
        .dark .nav-item .nav-tooltip { background: #e2e5ec; color: #1a1d23; }
        .nav-item .nav-tooltip::before {
            content: '';
            position: absolute;
            right: 100%; top: 50%; transform: translateY(-50%);
            border: 5px solid transparent;
            border-right-color: #1a1d23;
        }
        .dark .nav-item .nav-tooltip::before { border-right-color: #e2e5ec; }
 
        .sidebar.collapsed .nav-item:hover .nav-tooltip { display: block; }
 
        /* ========================================
           LOADING BAR (top)
        ======================================== */
        .loading-bar {
            position: fixed;
            top: 0; left: 0;
            height: 2.5px;
            background: linear-gradient(90deg, var(--red), #ff6b6b);
            z-index: 9999;
            width: 0;
            transition: width .3s ease;
        }
 
        /* ========================================
           RESPONSIVE TWEAKS
        ======================================== */
        @media (max-width: 767px) {
            .sidebar { width: var(--sidebar-w); }
            .sidebar.collapsed {
                width: var(--sidebar-w);
                transform: translateX(calc(-1 * var(--sidebar-w)));
            }
        }
    </style>
 
    @stack('styles')
</head>
 
<body class="{{ auth()->check() ? '' : 'bg-gray-50' }}"
      x-data="{
          sidebarOpen: window.innerWidth > 767 ? (localStorage.getItem('sidebarOpen') !== '0') : false,
          dropdownOpen: false,
          isMobile: window.innerWidth <= 767,
          toggleSidebar() {
              this.sidebarOpen = !this.sidebarOpen;
              if (!this.isMobile) localStorage.setItem('sidebarOpen', this.sidebarOpen ? '1' : '0');
          }
      }"
      @resize.window="isMobile = window.innerWidth <= 767; if (!isMobile && !sidebarOpen) sidebarOpen = true">
 
    <!-- Loading bar indicator -->
    <div class="loading-bar" id="loading-bar"></div>
 
    <div class="layout-shell">
 
        @auth
        {{-- ============================
             SIDEBAR BACKDROP (mobile)
        ============================= --}}
        <div class="sidebar-backdrop"
             :class="{ 'block': sidebarOpen && isMobile, 'hidden': !sidebarOpen || !isMobile }"
             @click="sidebarOpen = false">
        </div>
 
        {{-- ============================
             SIDEBAR
        ============================= --}}
        <aside class="sidebar" :class="{ 'collapsed': !sidebarOpen }">
 
            {{-- Logo --}}
            <div class="sidebar-logo">
                <img src="{{ asset('assets/logo.png') }}" alt="GORE Tacna"
                     onerror="this.outerHTML='<div style=\'width:32px;height:32px;background:var(--red);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0\'><i class=\'ph-fill ph-shield-check\' style=\'color:#fff;font-size:18px\'></i></div>'">
                <div class="sidebar-text-clip">
                    <span class="brand-text">SICORA
                        <span class="brand-sub">GORE Tacna</span>
                    </span>
                </div>
            </div>
 
            {{-- Navigation --}}
            <nav class="sidebar-nav">
 
                @auth
 
                {{-- ===== ADMIN ===== --}}
                @if(auth()->user()->rol === 'admin')
                <div class="nav-section-label">Principal</div>
                @php
                $navMain = [
                    ['route' => 'dashboard',           'icon' => 'ph-squares-four', 'label' => 'Dashboard',    'match' => 'dashboard'],
                    ['route' => 'admin.inventory',     'icon' => 'ph-radio',        'label' => 'Inventario',   'match' => 'admin.inventory*'],
                    ['route' => 'admin.users.index',   'icon' => 'ph-users-three',  'label' => 'Usuarios',     'match' => 'admin.users.*'],
                    ['route' => 'admin.areas.index',   'icon' => 'ph-buildings',    'label' => 'Áreas',        'match' => 'admin.areas.*'],
                ];
                $navSecondary = [
                    ['route' => 'profile.settings',   'icon' => 'ph-sliders-horizontal', 'label' => 'Configuración', 'match' => 'profile.*'],
                ];
                @endphp
                @foreach($navMain as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-item {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                   title="{{ $item['label'] }}">
                    <i class="ph-fill {{ $item['icon'] }}"></i>
                    <span class="sidebar-text-clip">{{ $item['label'] }}</span>
                    <span class="nav-tooltip">{{ $item['label'] }}</span>
                </a>
                @endforeach
 
                <div class="nav-section-label" style="margin-top:8px">Sistema</div>
                @foreach($navSecondary as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-item {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                   title="{{ $item['label'] }}">
                    <i class="ph-fill {{ $item['icon'] }}"></i>
                    <span class="sidebar-text-clip">{{ $item['label'] }}</span>
                    <span class="nav-tooltip">{{ $item['label'] }}</span>
                </a>
                @endforeach
                @endif
 
                {{-- ===== OPERADOR ===== --}}
                @if(auth()->user()->rol === 'operador')
                <div class="nav-section-label">Panel</div>
                @php
                $navItems = [
                    ['route' => 'operator.dashboard', 'icon' => 'ph-headset',    'label' => 'Panel Operador', 'match' => 'operator.dashboard'],
                    ['route' => 'profile.settings',   'icon' => 'ph-sliders-horizontal', 'label' => 'Configuración', 'match' => 'profile.*'],
                ];
                @endphp
                @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-item {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                   title="{{ $item['label'] }}">
                    <i class="ph-fill {{ $item['icon'] }}"></i>
                    <span class="sidebar-text-clip">{{ $item['label'] }}</span>
                    <span class="nav-tooltip">{{ $item['label'] }}</span>
                </a>
                @endforeach
                @endif
 
                {{-- ===== USUARIO ===== --}}
                @if(auth()->user()->rol === 'usuario')
                <div class="nav-section-label">Mis datos</div>
                @php
                $navItems = [
                    ['route' => 'user.dashboard',   'icon' => 'ph-radio',              'label' => 'Mis Equipos',   'match' => 'user.dashboard'],
                    ['route' => 'profile.settings', 'icon' => 'ph-sliders-horizontal', 'label' => 'Configuración', 'match' => 'profile.*'],
                ];
                @endphp
                @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-item {{ request()->routeIs($item['match']) ? 'active' : '' }}"
                   title="{{ $item['label'] }}">
                    <i class="ph-fill {{ $item['icon'] }}"></i>
                    <span class="sidebar-text-clip">{{ $item['label'] }}</span>
                    <span class="nav-tooltip">{{ $item['label'] }}</span>
                </a>
                @endforeach
                @endif
 
                @endauth
            </nav>
 
            {{-- Footer: user card + collapse toggle --}}
            <div class="sidebar-footer">
                {{-- User card --}}
                <div class="sidebar-user">
                    <div class="sidebar-avatar">{{ substr(auth()->user()->nombres,0,1) }}{{ substr(auth()->user()->apellidos,0,1) }}</div>
                    <div class="sidebar-user-info sidebar-text-clip">
                        <div class="sidebar-user-name">{{ auth()->user()->nombres }}</div>
                        <div class="sidebar-user-role">{{ auth()->user()->rol }}</div>
                    </div>
                </div>
 
                {{-- Toggle button --}}
                <button class="sidebar-toggle-btn" @click="toggleSidebar()" title="Colapsar menú">
                    <i class="ph" :class="sidebarOpen ? 'ph-arrow-left' : 'ph-arrow-right'"></i>
                </button>
            </div>
        </aside>
        @endauth
 
        {{-- ============================
             MAIN AREA
        ============================= --}}
        <div class="main-area">
 
            @auth
            {{-- ===== TOPBAR ===== --}}
            <header class="topbar">
                <div class="topbar-left">
                    {{-- Mobile hamburger --}}
                    <button class="mobile-menu-btn" @click="sidebarOpen = !sidebarOpen">
                        <i class="ph ph-list"></i>
                    </button>
 
                    {{-- Page indicator --}}
                    <div class="topbar-title">
                        <span class="dot"></span>
                        <span>@yield('page_title', 'Panel de Control')</span>
                    </div>
                </div>
 
                <div class="topbar-right">
                    {{-- Dark mode --}}
                    <button class="topbar-btn"
                            @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode ? '1' : '0')"
                            :title="darkMode ? 'Modo claro' : 'Modo oscuro'">
                        <i class="ph" :class="darkMode ? 'ph-sun' : 'ph-moon'"></i>
                    </button>
 
                    {{-- Notifications (decorative — wire up as needed) --}}
                    <button class="topbar-btn" title="Notificaciones">
                        <i class="ph ph-bell"></i>
                        {{-- Uncomment if you have unread notifications:
                        <span class="notif-dot"></span>
                        --}}
                    </button>
 
                    {{-- User info (desktop) --}}
                    <div class="topbar-user-info hidden sm:block">
                        <div class="name">{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</div>
                        <div class="role">{{ auth()->user()->rol }}</div>
                    </div>
 
                    {{-- Avatar + dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button class="avatar-btn" @click="open = !open">
                            {{ substr(auth()->user()->nombres,0,1) }}{{ substr(auth()->user()->apellidos,0,1) }}
                        </button>
 
                        <div class="dropdown-panel" x-show="open" @click.away="open = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             x-cloak>
                            <div class="dropdown-header">
                                <p>{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</p>
                                <p>{{ auth()->user()->rol }}</p>
                            </div>
                            <a href="{{ route('profile.settings') }}" class="dropdown-item">
                                <i class="ph-fill ph-user-circle-gear"></i> Mi Perfil
                            </a>
                            <a href="{{ route('profile.settings') }}" class="dropdown-item">
                                <i class="ph-fill ph-sliders-horizontal"></i> Configuración
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item danger">
                                    <i class="ph-fill ph-sign-out"></i> Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            @endauth
 
            {{-- ===== PAGE CONTENT ===== --}}
            <main class="page-content">
 
                {{-- Flash messages --}}
                <div class="flash-container">
                    @if(session('success'))
                    <div class="flash flash-success"
                         x-data="{ show: true }" x-show="show"
                         x-init="setTimeout(() => show = false, 4500)"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2">
                        <div class="flash-icon"><i class="ph-fill ph-check-circle"></i></div>
                        <div class="flash-body">
                            <p class="flash-title">Operación exitosa</p>
                            <p class="flash-msg">{{ session('success') }}</p>
                        </div>
                        <button class="flash-close" @click="show = false"><i class="ph ph-x"></i></button>
                    </div>
                    @endif
 
                    @if(session('error'))
                    <div class="flash flash-error"
                         x-data="{ show: true }" x-show="show"
                         x-init="setTimeout(() => show = false, 6000)"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2">
                        <div class="flash-icon"><i class="ph-fill ph-warning-circle"></i></div>
                        <div class="flash-body">
                            <p class="flash-title">Ha ocurrido un error</p>
                            <p class="flash-msg">{{ session('error') }}</p>
                        </div>
                        <button class="flash-close" @click="show = false"><i class="ph ph-x"></i></button>
                    </div>
                    @endif
 
                    @if($errors->any() && !session('success') && !session('error'))
                    <div class="flash flash-warning"
                         x-data="{ show: true }" x-show="show"
                         x-init="setTimeout(() => show = false, 7000)"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2">
                        <div class="flash-icon"><i class="ph-fill ph-warning"></i></div>
                        <div class="flash-body">
                            <p class="flash-title">Por favor corrija lo siguiente:</p>
                            <ul style="margin-top:4px; padding-left:14px; list-style:disc;">
                                @foreach($errors->all() as $error)
                                    <li class="flash-msg" style="margin-top:2px">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button class="flash-close" @click="show = false"><i class="ph ph-x"></i></button>
                    </div>
                    @endif
                </div>
 
                @yield('content')
            </main>
        </div>
 
    </div><!-- /layout-shell -->
 
    @stack('scripts')
 
    <script>
        // Apply dark class to html element (AlpineJS manages it via x-data on <html>)
        // Tiny loading bar on navigation
        document.addEventListener('DOMContentLoaded', () => {
            const bar = document.getElementById('loading-bar');
            if (bar) {
                bar.style.width = '100%';
                setTimeout(() => { bar.style.opacity = '0'; }, 400);
            }
        });
    </script>
</body>
</html>