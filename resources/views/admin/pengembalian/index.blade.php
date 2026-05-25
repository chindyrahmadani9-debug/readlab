@extends('admin.layouts.app')
@section('title', 'Kelola Pengembalian')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
@if(session('error')) <div class="alert-error">{{ session('error') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Pengembalian</div>
            <div class="admin-panel-sub">Catat buku yang sudah dikembalikan oleh pengguna.</div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pengguna</th>
                    <th>Buku</th>
                    <th>Jatuh Tempo</th>
                    <th>Dikembalikan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengembalian as $i => $item)
                    @php
                        $statusClass = [
                            'aktif' => 'badge-blue',
                            'terlambat' => 'badge-red',
                            'selesai' => 'badge-green',
                        ][$item->status] ?? 'badge-gray';
                    @endphp
                    <tr>
                        <td>{{ $pengembalian->firstItem() + $i }}</td>
                        <td><strong>{{ $item->user->nama ?? '-' }}</strong></td>
                        <td>{{ $item->buku->judul ?? '-' }}</td>
                        <td>{{ optional($item->tanggal_kembali)->format('d M Y') }}</td>
                        <td>{{ $item->tanggal_dikembalikan ? $item->tanggal_dikembalikan->format('d M Y') : '-' }}</td>
                        <td><span class="badge {{ $statusClass }}">{{ ucfirst($item->status) }}</span></td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.pengembalian.cetak-bukti', $item) }}" class="btn-outline" target="_blank">Cetak Bukti</a>
                                @if($item->status !== 'selesai')
                                    <form method="POST" action="{{ route('admin.pengembalian.kembalikan', $item) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn-outline" type="submit">Kembalikan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="7">Belum ada data pengembalian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrap">{{ $pengembalian->links() }}</div>
@endsection
