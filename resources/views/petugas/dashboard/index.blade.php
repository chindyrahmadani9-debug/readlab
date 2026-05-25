@extends('petugas.layouts.app')
@section('title', 'Dashboard Petugas')

@section('content')
<style>
    .quick-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .stats-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    @media (max-width: 900px) {
        .quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 700px) {
        .quick-grid { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
<div class="admin-panel" style="margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; gap:18px;">
    <div>
        <div class="admin-panel-title">Dashboard Petugas</div>
        <div class="admin-panel-sub">Pantau peminjaman, pengembalian, dan data buku dari satu halaman.</div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div><div class="stat-label">Total Buku</div><div class="stat-value">{{ $totalBuku }}</div></div></div>
    <div class="stat-card"><div><div class="stat-label">Total Peminjaman</div><div class="stat-value">{{ $totalPeminjaman }}</div></div></div>
    <div class="stat-card"><div><div class="stat-label">Total Pengembalian</div><div class="stat-value">{{ $pengembalianSelesai }}</div></div></div>
</div>

<div class="panel">
    <div class="panel-title">Aktivitas Cepat</div>
    <div class="panel-sub">Pilih menu kerja petugas.</div>
    <div class="quick-grid">
        <a class="quick-card" href="{{ route('petugas.dashboard') }}">Dashboard</a>
        <a class="quick-card" href="{{ route('petugas.buku.index') }}">Kelola Buku</a>
        <a class="quick-card" href="{{ route('petugas.peminjaman.index') }}">Peminjaman</a>
        <a class="quick-card" href="{{ route('petugas.pengembalian.index') }}">Pengembalian</a>
        <a class="quick-card" href="{{ route('petugas.profile') }}">Profile</a>
        <a class="quick-card" href="{{ route('petugas.laporan') }}">Laporan</a>
    </div>
</div>
@endsection
