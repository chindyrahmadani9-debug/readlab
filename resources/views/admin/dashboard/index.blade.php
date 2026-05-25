@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .quick-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    @media (max-width: 900px) {
        .quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 700px) {
        .quick-grid { grid-template-columns: 1fr; }
    }
</style>
<div class="admin-panel" style="margin-bottom:24px; display:flex; align-items:center; justify-content:space-between; gap:18px;">
    <div>
        <div class="admin-panel-title">Dashboard Admin</div>
        <div class="admin-panel-sub">Ringkasan sistem ReadLab dan akses cepat pengelolaan data.</div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card"><div><div class="stat-label">Total Buku</div><div class="stat-value">{{ $totalBuku }}</div></div></div>
    <div class="stat-card"><div><div class="stat-label">Total Kategori</div><div class="stat-value">{{ $totalKategori }}</div></div></div>
    <div class="stat-card"><div><div class="stat-label">Total Peminjaman</div><div class="stat-value">{{ $totalPeminjaman }}</div></div></div>
    <div class="stat-card"><div><div class="stat-label">Total Pengguna</div><div class="stat-value">{{ $totalPengguna }}</div></div></div>
</div>

<div class="panel">
    <div class="panel-title">Aktivitas Cepat</div>
    <div class="panel-sub">Pilih menu yang paling sering digunakan.</div>
    <div class="quick-grid">
        <a href="{{ route('admin.buku.index') }}" class="quick-card">Kelola Buku</a>
        <a href="{{ route('admin.kategori.index') }}" class="quick-card">Kelola Kategori</a>
        <a href="{{ route('admin.peminjaman.index') }}" class="quick-card">Peminjaman</a>
        <a href="{{ route('admin.pengembalian.index') }}" class="quick-card">Pengembalian</a>
        <a href="{{ route('admin.ulasan.index') }}" class="quick-card">Kelola Ulasan</a>
        <a href="{{ route('admin.pengguna.index') }}" class="quick-card">Pengguna</a>
        <a href="{{ route('admin.petugas.index') }}" class="quick-card">Petugas</a>
        <a href="{{ route('admin.profile') }}" class="quick-card">Profile</a>
        <a href="{{ route('admin.laporan') }}" class="quick-card">Laporan</a>
    </div>
</div>
@endsection
