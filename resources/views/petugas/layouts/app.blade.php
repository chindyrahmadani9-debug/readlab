<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - ReadLab Petugas</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #eef3f8; min-height: 100vh; color: #162033; }
        .sidebar {
            width: 200px; background: #3b6fa5; color: #fff; display: flex;
            flex-direction: column; padding: 0; height: 100vh; position: fixed; left: 0; top: 0;
            overflow-y: auto; z-index: 20;
        }
        .sidebar-logo { display: flex; flex-direction: column; align-items: center; padding: 28px 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.12); }
        .brand { font-size: 18px; font-weight: 700; letter-spacing: 1px; }
        .role-label { margin-top: 5px; font-size: 12px; color: rgba(255,255,255,0.75); }
        .sidebar-nav { flex: 1; padding: 16px 0; }
        .sidebar-nav a {
            display: block; padding: 10px 20px; color: rgba(255,255,255,0.85);
            text-decoration: none; font-size: 14px; border-radius: 0;
            transition: background 0.15s; border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.1); }
        .sidebar-nav a.active { background: rgba(255,255,255,0.15); color: #fff; font-weight: 600; border-left: 3px solid #fff; }
        .sidebar-bottom { padding: 16px 20px 24px; border-top: 1px solid rgba(255,255,255,0.12); }
        .logout-btn {
            display: flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.8);
            background: none; border: none; cursor: pointer; font-size: 13px; width: 100%; text-align: left;
        }
        .logout-btn:hover { color: #fff; }
        .main { min-height: 100vh; margin-left: 200px; display: flex; flex-direction: column; }
        .topbar {
            background: #3b6fa5; color: #fff; padding: 18px 28px; display: flex;
            align-items: center; justify-content: space-between; position: fixed; top: 0;
            left: 200px; right: 0; z-index: 15; min-height: 78px;
        }
        .topbar-left h2 { font-size: 13px; font-weight: 400; opacity: 0.85; }
        .topbar-left h1 { font-size: 22px; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .avatar {
            width: 42px; height: 42px; border-radius: 50%; background: #90bcff;
            color: #3b6fa5; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 16px; overflow: hidden;
        }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .content { padding: 106px 28px 28px; flex: 1; }
        .alert-success, .alert-error { padding: 10px 16px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .admin-panel {
            background: linear-gradient(135deg, #345f8f 0%, #477dad 100%);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 14px 36px rgba(32, 73, 117, 0.14);
        }
        .admin-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 16px; }
        .admin-panel-title { color: #fff; font-size: 20px; font-weight: 700; }
        .admin-panel-sub { color: rgba(255,255,255,0.78); font-size: 12px; margin-top: 4px; }
        .table-wrap {
            background: #fff;
            border: 1px solid #dfe7f1;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 8px 24px rgba(30, 42, 58, 0.06);
        }
        .admin-table { width: 100%; border-collapse: collapse; min-width: 760px; }
        .admin-table thead tr { background: #fff; border-bottom: 2px solid #e5e7eb; }
        .admin-table th { padding: 12px 14px; font-size: 13px; font-weight: 700; color: #1e2a3a; text-align: left; white-space: nowrap; }
        .admin-table tbody tr { border-bottom: 1px solid #f0f4fb; }
        .admin-table tbody tr:last-child { border-bottom: none; }
        .admin-table tbody tr:hover { background: #f6f9fd; }
        .admin-table td { padding: 11px 14px; font-size: 13px; color: #1e2a3a; vertical-align: top; }
        .empty-row td { text-align: center; padding: 40px; color: #6b7a99; }
        .badge { display: inline-flex; border-radius: 20px; padding: 3px 10px; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .badge-blue { background: #eff6ff; color: #3b6fa5; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: #f1f5f9; color: #475569; }
        .btn-outline, .btn-danger, .btn-primary {
            border-radius: 6px; padding: 6px 12px; font-size: 12px; font-weight: 700;
            cursor: pointer; text-decoration: none; border: 1.5px solid; background: #fff;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .btn-outline { color: #3b6fa5; border-color: #3b6fa5; }
        .btn-outline:hover { background: #3b6fa5; color: #fff; }
        .btn-danger { color: #be123c; border-color: #be123c; }
        .btn-danger:hover { background: #be123c; color: #fff; }
        .btn-primary { background: #fff; color: #3b6fa5; border-color: #fff; }
        .btn-primary:hover { background: #e0eaff; }
        .action-btns { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        .stats-grid, .quick-grid, .admin-cards, .detail-grid { display: grid; gap: 14px; }
        .stats-grid { grid-template-columns: repeat(4, 1fr); margin-bottom: 24px; }
        .quick-grid { grid-template-columns: repeat(4, 1fr); }
        .admin-cards, .detail-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin-bottom: 18px; }
        .stat-card {
            background: #3b6fa5;
            border-radius: 12px;
            padding: 16px 18px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .stat-label { font-size: 12px; opacity: 0.85; margin-bottom: 2px; }
        .stat-value { font-size: 24px; font-weight: 700; }
        .quick-card {
            background: #fff;
            border-radius: 10px;
            padding: 14px 10px;
            color: #2f638f;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #dfe7f1;
            box-shadow: 0 8px 20px rgba(30, 42, 58, 0.06);
            transition: background 0.15s, border-color 0.15s;
        }
        .quick-card:hover { background: #f3f8ff; border-color: #9fc0df; }
        .panel {
            background: #3b6fa5;
            border-radius: 14px;
            padding: 22px 24px;
        }
        .panel-title { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 6px; }
        .panel-sub { font-size: 12px; color: rgba(255,255,255,0.75); margin-bottom: 18px; }
        .info-card, .detail-item { background: #fff; border-radius: 10px; padding: 16px; color: #1e2a3a; }
        .info-label, .detail-item .label { color: #6b7a99; font-size: 12px; margin-bottom: 6px; }
        .info-value { font-size: 24px; font-weight: 800; }
        .detail-item .value { font-weight: 700; }
        .pagination-wrap { margin-top: 16px; }
        .report-signature {
            display: grid;
            grid-template-columns: repeat(2, minmax(180px, 1fr));
            gap: 18px;
            margin-top: 22px;
        }
        .signature-box {
            background: #fff;
            border-radius: 10px;
            padding: 18px;
            color: #1e2a3a;
            min-height: 120px;
        }
        .signature-box div { color: #6b7a99; font-size: 12px; margin-bottom: 42px; }
        .signature-box strong { display: block; font-size: 14px; }
        .signature-box span { color: #6b7a99; font-size: 12px; }
        @media (max-width: 900px) {
            .sidebar { width: 180px; }
            .main { margin-left: 180px; }
            .topbar { left: 180px; }
            .stats-grid, .quick-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 700px) {
            .sidebar { position: static; width: 100%; height: auto; }
            .main { margin-left: 0; }
            .topbar { position: static; flex-direction: column; align-items: flex-start; min-height: auto; gap: 12px; }
            .content { padding: 18px; }
            .stats-grid, .quick-grid { grid-template-columns: 1fr; }
        }
        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main { margin-left: 0; min-height: auto; }
            .content { padding: 0; }
            body { background: #fff; }
            .admin-panel { background: #fff; padding: 0; }
            .admin-panel-title { color: #1e2a3a; }
            .admin-panel-sub { color: #6b7a99; }
            .report-signature { page-break-inside: avoid; }
            .signature-box { border: 1px solid #e5e7eb; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="brand">ReadLab</div>
            <div class="role-label">Petugas</div>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('petugas.dashboard') }}" class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('petugas.buku.index') }}" class="{{ request()->routeIs('petugas.buku.*') ? 'active' : '' }}">Kelola Buku</a>
            <a href="{{ route('petugas.peminjaman.index') }}" class="{{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">Kelola Peminjaman</a>
            <a href="{{ route('petugas.pengembalian.index') }}" class="{{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}">Kelola Pengembalian</a>
            <a href="{{ route('petugas.profile') }}" class="{{ request()->routeIs('petugas.profile') ? 'active' : '' }}">Profile</a>
            <a href="{{ route('petugas.laporan') }}" class="{{ request()->routeIs('petugas.laporan') ? 'active' : '' }}">Laporan</a>
        </nav>
        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('petugas.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <div class="topbar-left">
                <h2>@yield('title', 'Dashboard Petugas')</h2>
                <h1>Hi, {{ auth()->guard('petugas')->user()->name }}</h1>
            </div>
            <div class="topbar-right">
                <div class="avatar">
                    @if(auth()->guard('petugas')->user()->foto)
                        <img src="{{ asset('storage/'.auth()->guard('petugas')->user()->foto) }}" alt="foto">
                    @else
                        {{ strtoupper(substr(auth()->guard('petugas')->user()->name, 0, 1)) }}
                    @endif
                </div>
                <span>{{ auth()->guard('petugas')->user()->name }}</span>
            </div>
        </div>
        <div class="content">
            @yield('content')
        </div>
    </div>
</body>
</html>
