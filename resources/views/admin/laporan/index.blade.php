@extends('admin.layouts.app')
@section('title', 'Laporan')

@section('content')
@php
    $judulLaporan = match ($jenis) {
        'peminjaman' => 'Data Peminjaman',
        'pengembalian' => 'Data Pengembalian',
        'user' => 'Data User',
        default => 'Data Buku',
    };
@endphp
<style>
    .report-title {
        background: #fff;
        border: 1px solid #dfe7f1;
        border-radius: 10px;
        color: #1e2a3a;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 12px;
        padding: 12px 14px;
        text-align: center;
    }

    @media print {
        .action-btns, .admin-cards, .pagination-wrap {
            display: none !important;
        }

        .table-wrap {
            border: 0 !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .admin-table {
            min-width: 0 !important;
        }

        .report-signature {
            display: grid !important;
        }
    }
</style>
<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Laporan Perpustakaan</div>
            <div class="admin-panel-sub">Pilih jenis laporan melalui dropdown.</div>
        </div>
        <div class="action-btns no-print">
            <form method="GET" action="{{ route('admin.laporan') }}">
                <select name="jenis" class="btn-primary" onchange="this.form.submit()">
                    <option value="buku" {{ $jenis === 'buku' ? 'selected' : '' }}>Data Buku</option>
                    <option value="peminjaman" {{ $jenis === 'peminjaman' ? 'selected' : '' }}>Data Peminjaman</option>
                    <option value="pengembalian" {{ $jenis === 'pengembalian' ? 'selected' : '' }}>Data Pengembalian</option>
                    <option value="user" {{ $jenis === 'user' ? 'selected' : '' }}>Data User</option>
                </select>
            </form>
            <button type="button" class="btn-primary" onclick="window.print()">Cetak PDF Data {{ ucfirst($jenis) }}</button>
        </div>
    </div>

    <div class="admin-cards">
        <div class="info-card"><div class="info-label">Data Buku</div><div class="info-value">{{ $statistik['totalBuku'] }}</div></div>
        <div class="info-card"><div class="info-label">Data Peminjaman</div><div class="info-value">{{ $statistik['totalPeminjaman'] }}</div></div>
        <div class="info-card"><div class="info-label">Data Pengembalian</div><div class="info-value">{{ $statistik['pengembalianSelesai'] }}</div></div>
        <div class="info-card"><div class="info-label">Data User</div><div class="info-value">{{ $statistik['totalPengguna'] }}</div></div>
    </div>

    <div class="report-title">Laporan {{ $judulLaporan }}</div>

    <div class="table-wrap">
        <table class="admin-table">
            @if($jenis === 'buku')
                <thead><tr><th>No</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th></tr></thead>
                <tbody>
                    @forelse($data as $i => $item)
                        <tr><td>{{ $data->firstItem() + $i }}</td><td><strong>{{ $item->judul }}</strong></td><td>{{ $item->penulis }}</td><td>{{ $item->kategori->nama ?? $item->genre ?? '-' }}</td><td>{{ $item->tahun ?? '-' }}</td><td>{{ $item->stok }}</td></tr>
                    @empty <tr class="empty-row"><td colspan="6">Belum ada data buku.</td></tr> @endforelse
                </tbody>
            @elseif($jenis === 'user')
                <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Email</th><th>Alamat</th><th>Status</th><th>Total Pinjam</th></tr></thead>
                <tbody>
                    @forelse($data as $i => $item)
                        @php $status = $item->status ?? 'aktif'; @endphp
                        <tr><td>{{ $data->firstItem() + $i }}</td><td><strong>{{ $item->nama }}</strong></td><td>{{ $item->username }}</td><td>{{ $item->email }}</td><td>{{ $item->kecamatan }}</td><td><span class="badge {{ $status === 'aktif' ? 'badge-green' : 'badge-red' }}">{{ ucfirst($status) }}</span></td><td>{{ $item->peminjaman_count }}</td></tr>
                    @empty <tr class="empty-row"><td colspan="7">Belum ada data user.</td></tr> @endforelse
                </tbody>
            @else
                <thead><tr><th>No</th><th>Pengguna</th><th>Buku</th><th>Pinjam</th><th>Kembali</th><th>Dikembalikan</th><th>Status</th><th>Petugas</th></tr></thead>
                <tbody>
                    @forelse($data as $i => $item)
                        <tr>
                            <td>{{ $data->firstItem() + $i }}</td>
                            <td>{{ $item->user->nama ?? '-' }}</td>
                            <td>{{ $item->buku->judul ?? '-' }}</td>
                            <td>{{ optional($item->tanggal_pinjam)->format('d M Y') }}</td>
                            <td>{{ optional($item->tanggal_kembali)->format('d M Y') }}</td>
                            <td>{{ $item->tanggal_dikembalikan ? $item->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>{{ $jenis === 'pengembalian' ? ($item->dikembalikanOleh->name ?? $item->dikembalikanPetugas->name ?? '-') : ($item->disetujuiOleh->name ?? $item->disetujuiPetugas->name ?? '-') }}</td>
                        </tr>
                    @empty <tr class="empty-row"><td colspan="8">Belum ada data.</td></tr> @endforelse
                </tbody>
            @endif
        </table>
    </div>

    <div class="report-signature">
        <div class="signature-box">
            <div>Dicetak oleh,</div>
            <strong>{{ auth()->guard('admin')->user()->name }}</strong>
            <span>{{ now()->format('d M Y') }}</span>
        </div>
        <div class="signature-box">
            <div>Mengetahui,</div>
            <strong>Admin Perpustakaan</strong>
            <span>ReadLab</span>
        </div>
    </div>
</div>

@endsection
