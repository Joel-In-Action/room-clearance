<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|jetbrains-mono:400,600" rel="stylesheet">

    <style>
        :root {
            --bg:          #0F172A;
            --sidebar-bg:  #1E293B;
            --surface:     #1E293B;
            --surface-2:   #334155;
            --border:      #334155;
            --text:        #F1F5F9;
            --text-muted:  #94A3B8;
            --text-dim:    #64748B;
            --vacant:      #22C55E;
            --inhouse:     #3B82F6;
            --departure:   #EF4444;
            --undermaintenance: #f97316;
            --waiting:     #F59E0B;
            --ready:       #A855F7;
            --accent:      #F59E0B;
            --radius:      10px;
            --sidebar-w:   260px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        body { display: flex; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--surface-2); border-radius: 10px; }

        /* ══════════════════════════════ SIDEBAR ══ */
        #sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 40;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-logo {
            width: 210px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            overflow: hidden; /* to contain the logo */
        }

        .brand-logo img {
            max-width: 70%;
            max-height: 70%;
            display: block;
        }

        .sidebar-brand p  { font-size: 10px; color: var(--text-muted); text-transform: uppercase; letter-spacing: .08em; }

        .sidebar-close {
            display: none;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
        }
        .sidebar-close svg { width: 20px; height: 20px; }

        .role-badge {
            margin: 14px 16px;
            padding: 9px 12px;
            background: var(--surface-2);
            border-radius: 9px;
            display: flex; align-items: center; gap: 10px;
        }

        .role-avatar {
            width: 34px; height: 34px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: #0F172A; flex-shrink: 0;
        }

        .role-name  { font-size: 13px; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .role-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--accent); margin-top: 1px; }

        nav.sidebar-nav { padding: 6px 10px; flex: 1; }

        .nav-section { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: var(--text-dim); padding: 12px 10px 5px; }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: var(--text-muted); text-decoration: none;
            font-size: 13px; font-weight: 500;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
        }
        .nav-item:hover  { background: var(--surface-2); color: var(--text); }
        .nav-item.active { background: rgba(245,158,11,.12); color: var(--accent); }
        .nav-item svg    { width: 16px; height: 16px; flex-shrink: 0; }

        .nav-badge {
            margin-left: auto;
            background: var(--departure);
            color: #fff; font-size: 10px; font-weight: 700;
            border-radius: 20px; padding: 1px 7px;
        }

        .sidebar-legend {
            padding: 14px 20px;
            border-top: 1px solid var(--border);
            flex-shrink: 0;
        }
        .sidebar-legend h3 { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; color: var(--text-dim); margin-bottom: 10px; }
        .leg-item  { display: flex; align-items: center; gap: 8px; font-size: 11.5px; color: var(--text-muted); margin-bottom: 6px; }
        .leg-dot   { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

        .sidebar-footer { padding: 10px; border-top: 1px solid var(--border); flex-shrink: 0; }
        .sidebar-footer form button {
            width: 100%; display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; background: none; border: none; border-radius: 8px;
            color: var(--text-muted); font-size: 13px; font-weight: 500;
            cursor: pointer; transition: background .15s, color .15s; font-family: inherit;
        }
        .sidebar-footer form button:hover { background: rgba(239,68,68,.1); color: #EF4444; }
        .sidebar-footer form button svg  { width: 16px; height: 16px; }

        /* ══════════════════════════════ MAIN ══ */
        #main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            background: var(--sidebar-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 58px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 30;
        }
        .topbar-left { display: flex; align-items: center; min-width: 0; }
        .topbar-title { font-size: 15px; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .topbar-meta  { font-size: 11.5px; color: var(--text-dim); display: flex; align-items: center; gap: 6px; white-space: nowrap; flex-shrink: 0; }
        .live-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--vacant); animation: pulse 2s infinite; flex-shrink: 0; }

        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.35} }

        .flash {
            margin: 14px 28px 0;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13px;
            display: flex; align-items: center; gap: 8px;
        }
        .flash svg { width: 16px; height: 16px; flex-shrink: 0; }
        .flash.success { background: rgba(34,197,94,.1); border: 1px solid rgba(34,197,94,.25); color: #86efac; }
        .flash.error   { background: rgba(239,68,68,.1); border: 1px solid rgba(239,68,68,.25); color: #fca5a5; }

        .page-content { padding: 28px; flex: 1; min-width: 0; overflow-x: hidden; }

        .sr-only { position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0; }

        /* ══════════════════════════════ MOBILE TOGGLE / OVERLAY ══ */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text);
            cursor: pointer;
            padding: 6px;
            margin-right: 10px;
            flex-shrink: 0;
        }
        .menu-toggle svg { width: 22px; height: 22px; }

        #sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 35;
        }

        /* ══════════════════════════════ RESPONSIVE ══ */
        @media (max-width: 768px) {
            body { display: block; }

            #sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
                width: min(82vw, 300px);
                z-index: 50;
            }
            #sidebar.open { transform: translateX(0); }
            .sidebar-close { display: inline-flex; }

            #sidebar-overlay.open { display: block; }

            #main {
                margin-left: 0;
                width: 100%;
            }

            .menu-toggle { display: inline-flex; }

            .topbar { padding: 0 14px; }
            .topbar-title { font-size: 14px; }
            .topbar-meta  { display: none; }

            .page-content { padding: 14px; }

            .flash { margin: 10px 14px 0; }
        }

        @media (max-width: 480px) {
            .page-content { padding: 10px; }
            .sidebar-brand { padding: 18px 16px 16px; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Mobile dark overlay behind open sidebar --}}
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

{{-- ══════════════════════════════════════════ SIDEBAR ══ --}}
<aside id="sidebar">

    <div class="sidebar-brand">
        <div class="brand-logo">
            <img src="{{ asset('Logo.png')}}" alt="Logo" >
        </div>
        <button class="sidebar-close" onclick="closeSidebar()" aria-label="Close menu">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    @auth
    <div class="role-badge">
        <div class="role-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div style="min-width:0">
            <div class="role-name">{{ auth()->user()->name }}</div>
            <div class="role-label">{{ ucfirst(auth()->user()->role ?? 'reception') }}</div>
        </div>
    </div>
    @endauth

    <nav class="sidebar-nav" onclick="closeSidebarOnNav(event)">
        @yield('sideopt')
    </nav>

    <div class="sidebar-legend">
        <h3>Status Key</h3>
        <div class="leg-item"><div class="leg-dot" style="background:var(--vacant)"></div>Vacant</div>
        <div class="leg-item"><div class="leg-dot" style="background:var(--inhouse)"></div>In House</div>
        <div class="leg-item"><div class="leg-dot" style="background:var(--departure)"></div>Departure — Pending</div>
        <div class="leg-item"><div class="leg-dot" style="background:var(--undermaintenance)"></div>Under Maintenance</div>
        <div class="leg-item"><div class="leg-dot" style="background:var(--waiting)"></div>Awaiting Supervisor</div>
        <div class="leg-item"><div class="leg-dot" style="background:var(--ready)"></div>Confirmed — Ready</div>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Sign Out
            </button>
        </form>
    </div>

</aside>

{{-- ══════════════════════════════════════════ MAIN ══ --}}
<div id="main">

    <header class="topbar">
        <div class="topbar-left">
            <button class="menu-toggle" onclick="openSidebar()" aria-label="Open menu">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <span class="topbar-title">@yield('title', 'Dashboard')</span>
        </div>
        <div class="topbar-meta">
            <span class="live-dot"></span>
            Live · {{ now()->format('D, d M Y') }}
        </div>
    </header>

    @if(session('success'))
    <div class="flash success">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="flash error">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
    </div>
    @endif

    <main class="page-content">
        @yield('content')
    </main>

</div>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.add('open');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('open');
    }
    // Auto-close menu after tapping a nav link (mobile)
    function closeSidebarOnNav(e) {
        if (e.target.closest('a.nav-item') && window.innerWidth <= 768) {
            closeSidebar();
        }
    }
</script>

@stack('scripts')
</body>
</html>