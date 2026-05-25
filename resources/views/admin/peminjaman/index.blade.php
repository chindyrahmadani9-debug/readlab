@extends('admin.layouts.app')
@section('title', 'Kelola Peminjaman')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert-error">{{ session('error') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Peminjaman</div>
            <div class="admin-panel-sub">Pantau dan proses pengajuan peminjaman buku.</div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pengguna</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Persetujuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $item)
                    @php
                        $approvalClass = [
                            'menunggu' => 'badge-yellow',
                            'disetujui' => 'badge-green',
                            'ditolak' => 'badge-red',
                        ][$item->status_persetujuan] ?? 'badge-gray';

                        $statusClass = [
                            'aktif' => 'badge-blue',
                            'terlambat' => 'badge-red',
                            'selesai' => 'badge-green',
                        ][$item->status] ?? 'badge-gray';
                    @endphp
                    <tr>
                        <td>{{ $peminjaman->firstItem() + $i }}</td>
                        <td>
                            <strong>{{ $item->user->nama ?? '-' }}</strong><br>
                            <span style="color:#6b7a99">{{ $item->user->email ?? '-' }}</span>
                        </td>
                        <td>
                            <strong>{{ $item->buku->judul ?? '-' }}</strong><br>
                            <span style="color:#6b7a99">{{ $item->buku->kategori->nama ?? $item->buku->genre ?? '-' }}</span>
                        </td>
                        <td>{{ optional($item->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>{{ optional($item->tanggal_kembali)->format('d M Y') }}</td>
                        <td><span class="badge {{ $approvalClass }}">{{ ucfirst($item->status_persetujuan) }}</span></td>
                        <td><span class="badge {{ $statusClass }}">{{ ucfirst($item->status) }}</span></td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.peminjaman.cetak-bukti', $item) }}" class="btn-outline" target="_blank">Cetak Bukti</a>
                                @if($item->status_persetujuan === 'menunggu')
                                    <form method="POST" action="{{ route('admin.peminjaman.setujui', $item) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn-outline" type="submit">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.peminjaman.tolak', $item) }}" onsubmit="return confirm('Tolak peminjaman ini?')">
                                        @csrf @method('PATCH')
                                        <button class="btn-danger" type="submit">Tolak</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="8">Belum ada data peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrap">{{ $peminjaman->links() }}</div>
@endsection
