<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIPERON - Sistem Monitoring dan Rekomendasi Kunjungan Rombongan DISPERSIP Provinsi Kalimantan Selatan.">
    <meta property="og:title" content="SIPERON | DISPERSIP Kalsel">
    <meta property="og:description" content="Dashboard profesional untuk rekomendasi layanan kunjungan rombongan perpustakaan.">
    <meta property="og:image" content="{{ asset('images/siperon.png') }}">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0f2f5f">
    <title>SIPERON | Sistem Informasi Pelayanan Rombongan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/siperon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/siperon.png') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --navy: #0f2f5f;
            --navy-dark: #071b34;
            --bg: #f4f7fb;
            --panel: #fff;
            --text: #172033;
            --muted: #64748b;
            --line: #dce5f0;
            --blue: #2563eb;
            --green: #16a34a;
            --orange: #f59e0b;
            --red: #dc2626;
            --shadow: 0 18px 45px rgba(15, 23, 42, .08);
            --radius: 14px;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: var(--bg); color: var(--text); font-family: Arial, Helvetica, sans-serif; }
        a { color: inherit; text-decoration: none; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 8px; font-size: clamp(24px, 3vw, 34px); line-height: 1.12; }
        h2 { margin-bottom: 12px; font-size: 20px; }
        h3 { margin-bottom: 8px; font-size: 15px; }
        p { line-height: 1.55; }
        .muted { color: var(--muted); font-size: 13px; }
        .app { min-height: 100vh; display: grid; grid-template-columns: 280px minmax(0, 1fr); }
        .sidebar { position: sticky; top: 0; height: 100vh; padding: 22px 18px; color: #dbeafe; background: linear-gradient(180deg, var(--navy), var(--navy-dark)); overflow-y: auto; }
        .brand { display: flex; gap: 12px; align-items: center; padding: 8px; margin-bottom: 22px; }
        .brand img { width: 48px; height: 48px; border-radius: 12px; box-shadow: 0 10px 24px rgba(0,0,0,.18); background: #fff; object-fit: contain; padding: 3px; }
        .brand b { display: block; color: #fff; font-size: 15px; line-height: 1.25; }
        .brand small { color: #a7c3ee; }
        .side-link { display: flex; align-items: center; gap: 10px; min-height: 46px; padding: 11px 12px; margin: 5px 0; border-radius: 12px; color: #c7d8f6; font-weight: 800; font-size: 14px; transition: .18s ease; }
        .side-link:hover, .side-link.active { background: rgba(255,255,255,.13); color: #fff; transform: translateX(2px); }
        .side-icon { width: 26px; height: 26px; display: grid; place-items: center; border-radius: 8px; background: rgba(255,255,255,.12); font-size: 14px; }
        .main { min-width: 0; display: flex; min-height: 100vh; flex-direction: column; }
        .topbar { position: sticky; top: 0; z-index: 20; min-height: 74px; padding: 14px 24px; display: flex; align-items: center; justify-content: flex-end; gap: 18px; background: rgba(255,255,255,.93); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line); box-shadow: 0 8px 24px rgba(15, 23, 42, .04); }
        .topbar-clock { color: #334155; font-weight: 900; line-height: 1.35; text-align: right; }
        .profile { display: flex; align-items: center; gap: 10px; color: #334155; font-size: 13px; font-weight: 900; }
        .notification { position: relative; }
        .notif-btn { position: relative; width: 40px; min-height: 40px; padding: 0; border-radius: 999px; background: #eef4ff; color: var(--navy); }
        .notif-badge { position: absolute; top: -5px; right: -5px; min-width: 19px; height: 19px; padding: 0 5px; display: grid; place-items: center; border-radius: 999px; background: var(--red); color: #fff; font-size: 11px; }
        .notif-menu { position: absolute; right: 0; top: 48px; width: min(340px, calc(100vw - 42px)); display: none; padding: 10px; border: 1px solid var(--line); border-radius: 12px; background: #fff; box-shadow: var(--shadow); z-index: 40; }
        .notification.open .notif-menu { display: grid; gap: 8px; }
        .notif-item { padding: 10px; border-radius: 10px; background: #f8fafc; color: #334155; font-size: 12px; line-height: 1.45; }
        .notif-item b { color: var(--navy); }
        .avatar { width: 38px; height: 38px; border-radius: 999px; display: grid; place-items: center; background: var(--navy); color: #fff; }
        .content { width: min(1320px, calc(100% - 40px)); margin: 0 auto; padding: 24px 0 34px; flex: 1; }
        .page-hero, .card { background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); padding: 18px; box-shadow: var(--shadow); }
        .page-hero { display: flex; justify-content: space-between; align-items: center; gap: 16px; overflow: hidden; position: relative; }
        .page-hero:after { content: "BOOK"; position: absolute; right: 24px; bottom: -22px; color: rgba(15,47,95,.05); font-size: 96px; font-weight: 900; letter-spacing: 8px; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .btn, button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 40px; padding: 10px 14px; border: 0; border-radius: 10px; background: var(--blue); color: #fff; font: inherit; font-size: 13px; font-weight: 900; cursor: pointer; transition: .18s ease; }
        .btn:hover, button:hover { transform: translateY(-1px); filter: brightness(.96); }
        .btn.navy, button.navy { background: var(--navy); }
        .btn.green, button.green { background: var(--green); }
        .btn.orange, button.orange { background: var(--orange); }
        .btn.red, button.red { background: var(--red); }
        .btn.gray, button.gray { background: #64748b; }
        .btn.light, button.light { background: #eef4ff; color: var(--navy); }
        .notice { margin: 16px 0; padding: 14px 16px; border-radius: 12px; border: 1px solid #bfdbfe; background: #eff6ff; color: #1e3a8a; }
        .notice.success { border-color: #bbf7d0; background: #ecfdf5; color: #166534; }
        .notice.error { border-color: #fecaca; background: #fef2f2; color: #991b1b; }
        .grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px; margin-top: 16px; }
        .span-3 { grid-column: span 3; } .span-4 { grid-column: span 4; } .span-5 { grid-column: span 5; } .span-6 { grid-column: span 6; } .span-7 { grid-column: span 7; } .span-12 { grid-column: span 12; }
        .stat-card { min-height: 126px; color: #fff; border: 0; overflow: hidden; position: relative; }
        .stat-card:after { content: ""; position: absolute; width: 120px; height: 120px; right: -42px; top: -42px; border-radius: 999px; background: rgba(255,255,255,.17); }
        .stat-card b { display: block; margin-top: 10px; font-size: 34px; }
        .stat-blue { background: linear-gradient(135deg, #2563eb, #123b75); }
        .stat-green { background: linear-gradient(135deg, #16a34a, #0f766e); }
        .stat-orange { background: linear-gradient(135deg, #f59e0b, #b45309); }
        .stat-red { background: linear-gradient(135deg, #dc2626, #991b1b); }
        label { display: block; margin-bottom: 7px; color: #334155; font-size: 13px; font-weight: 900; }
        input, select, textarea { width: 100%; min-height: 44px; margin-bottom: 12px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: var(--text); font: inherit; outline: none; }
        textarea { min-height: 92px; resize: vertical; }
        input:focus, select:focus, textarea:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(37, 99, 235, .12); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .badge { display: inline-flex; min-height: 25px; align-items: center; padding: 4px 9px; border-radius: 999px; background: #e2e8f0; color: #334155; font-size: 12px; font-weight: 900; white-space: nowrap; }
        .badge.kecil { background: #dcfce7; color: #166534; } .badge.sedang { background: #fef3c7; color: #92400e; } .badge.besar { background: #fee2e2; color: #991b1b; }
        .badge.disetujui { background: #dcfce7; color: #166534; } .badge.ditolak { background: #fee2e2; color: #991b1b; } .badge.menunggu { background: #fef3c7; color: #92400e; } .badge.info { background: #dbeafe; color: #1d4ed8; }
        .table-tools { display: grid; grid-template-columns: minmax(220px, 1fr) repeat(5, minmax(130px, 170px)); gap: 10px; align-items: center; margin-bottom: 14px; }
        .table-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
        table { width: 100%; min-width: 1220px; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; font-size: 13px; }
        th { background: #f8fafc; color: #334155; font-size: 11px; text-transform: uppercase; letter-spacing: 0; cursor: pointer; }
        tr:hover td { background: #fbfdff; }
        .pagination { display: flex; justify-content: flex-end; align-items: center; gap: 8px; margin-top: 14px; }
        .progress { height: 9px; overflow: hidden; border-radius: 999px; background: #e2e8f0; }
        .progress span { display: block; height: 100%; border-radius: inherit; transition: width .35s ease; }
        .capacity-list, .timeline { display: grid; gap: 12px; }
        .capacity-row { display: grid; grid-template-columns: 145px 1fr 68px; gap: 10px; align-items: center; }
        .timeline-item { padding: 12px; border: 1px solid var(--line); border-radius: 12px; background: #fbfdff; }
        .chart-card { min-height: 410px; }
        .chart-card canvas { max-height: 300px; }
        .chart-note { margin: 10px 0 0; color: var(--muted); font-size: 12px; line-height: 1.5; }
        .chart-shell { height: 300px; min-width: 0; padding-top: 8px; }
        .mini-stat { display: grid; gap: 5px; padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: #fbfdff; }
        .legend { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-top: 12px; }
        .legend-dot { width: 10px; height: 10px; border-radius: 999px; display: inline-block; }
        .footer { padding: 18px 24px; color: #dbeafe; background: #0b1c33; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; }
        .book-pattern { background-image: radial-gradient(circle at 1px 1px, rgba(15,47,95,.12) 1px, transparent 0); background-size: 18px 18px; }
        @media (max-width: 1040px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { position: relative; height: auto; }
            .topbar { position: relative; justify-content: space-between; flex-wrap: wrap; }
            .span-3, .span-4, .span-5, .span-6, .span-7, .span-12 { grid-column: span 12; }
            .page-hero, .form-row, .table-tools, .capacity-row { display: grid; grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@php
    $loginName = $loginName ?? session('login_name') ?? optional(Auth::user())->name ?? 'Admin Perpustakaan';
    $role = $role ?? optional(Auth::user())->role ?? session('role') ?? 'user';
    $active = $active ?? '';
    $adminRoles = ['admin', 'super_admin', 'admin_umum', 'admin_anak', 'admin_teater'];
    $isAdminRole = in_array($role, $adminRoles, true);
    $links = $isAdminRole
        ? [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'D', 'route' => 'dashboard'],
            ['key' => 'input', 'label' => 'Input Kunjungan', 'icon' => '+', 'route' => 'booking.input'],
            ['key' => 'data', 'label' => 'Data Rombongan', 'icon' => 'R', 'route' => 'booking.data'],
            ['key' => 'analysis', 'label' => 'Grafik & Analisis', 'icon' => 'G', 'route' => 'booking.analysis'],
            ['key' => 'monitoring', 'label' => 'Monitoring', 'icon' => 'M', 'route' => 'booking.monitoring'],
            ['key' => 'about', 'label' => 'Tentang SIPERON', 'icon' => 'I', 'route' => 'booking.about'],
        ]
        : [
            ['key' => 'input', 'label' => 'Input Kunjungan', 'icon' => '+', 'route' => 'booking.input'],
            ['key' => 'data', 'label' => 'Status Kunjungan', 'icon' => 'S', 'route' => 'booking.data'],
            ['key' => 'about', 'label' => 'Tentang SIPERON', 'icon' => 'I', 'route' => 'booking.about'],
        ];
    if (($isDeveloper ?? false) && $isAdminRole) {
        $links[] = ['key' => 'developer', 'label' => 'Developer Panel', 'icon' => 'DEV', 'route' => 'developer.panel'];
    }
@endphp
<div class="app">
    <aside class="sidebar">
        <a class="brand" href="{{ route($isAdminRole ? 'dashboard' : 'booking.input') }}">
            <img src="{{ asset('images/perpustakaan.png') }}" alt="Logo DISPERSIP">
            <span><b>SIPERON</b><small>Sistem Informasi Pelayanan Rombongan</small></span>
        </a>
        @foreach($links as $link)
            <a class="side-link {{ $active === $link['key'] ? 'active' : '' }}" href="{{ route($link['route']) }}">
                <span class="side-icon">{{ $link['icon'] }}</span>{{ $link['label'] }}
            </a>
        @endforeach
    </aside>
    <section class="main">
        <header class="topbar">
            <div class="topbar-clock"><span id="realtimeDate"></span><br><span id="realtimeTime"></span></div>
            <div class="profile">
                @if($isAdminRole)
                    <div class="notification" id="adminNotification">
                        <button class="notif-btn" type="button" id="notifToggle">!</button>
                        @if(($adminNotificationCount ?? 0) > 0)<span class="notif-badge">{{ $adminNotificationCount }}</span>@endif
                        <div class="notif-menu">
                            @forelse(($adminNotifications ?? collect()) as $notif)
                                <div class="notif-item"><b>Pengajuan baru</b><br>Pengajuan baru dari {{ $notif->instansi }} menunggu persetujuan.</div>
                            @empty
                                <div class="notif-item">Belum ada pengajuan baru.</div>
                            @endforelse
                        </div>
                    </div>
                @endif
                <span class="avatar">{{ strtoupper(substr($loginName, 0, 1)) }}</span>
                <span>{{ strtoupper($role) }} - {{ $loginName }}</span>
                <form action="{{ route('logout.role') }}" method="POST">@csrf<button class="gray" type="submit">Logout</button></form>
            </div>
        </header>
        <main class="content book-pattern">
            @if (session('success'))<div class="notice success">{{ session('success') }}</div>@endif
            @if ($errors->any())
                <div class="notice error"><b>Periksa kembali:</b><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
        <footer class="footer">
            <span>&copy; <span id="yearNow"></span> SIPERON - DISPERSIP Provinsi Kalimantan Selatan</span>
            <span>Mahasiswa PKL Informatika</span>
        </footer>
    </section>
</div>
<script>
    function renderTime() {
        const now = new Date();
        document.getElementById('realtimeDate').textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        document.getElementById('realtimeTime').textContent = 'pukul ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        document.getElementById('yearNow').textContent = now.getFullYear();
    }
    renderTime();
    setInterval(renderTime, 30000);
    document.getElementById('notifToggle')?.addEventListener('click', () => {
        document.getElementById('adminNotification')?.classList.toggle('open');
    });
</script>
@stack('scripts')
</body>
</html>
