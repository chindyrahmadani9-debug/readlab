@extends('admin.layouts.app')
@section('title', 'Kelola Ulasan')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Ulasan</div>
            <div class="admin-panel-sub">Lihat rating dan ulasan dari pengguna.</div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pengguna</th>
                    <th>Buku</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasan as $i => $item)
                    <tr>
                        <td>{{ $ulasan->firstItem() + $i }}</td>
                        <td>{{ $item->user->nama ?? '-' }}</td>
                        <td><strong>{{ $item->buku->judul ?? '-' }}</strong></td>
                        <td><span class="badge badge-yellow">{{ $item->rating }}/5</span></td>
                        <td>{{ $item->isi_ulasan ?? '-' }}</td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.ulasan.destroy', $item) }}" onsubmit="return confirm('Hapus ulasan pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="7">Belum ada ulasan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrap">{{ $ulasan->links() }}</div>
@endsection
