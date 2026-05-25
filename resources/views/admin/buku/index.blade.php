@extends('admin.layouts.app')
@section('title', 'Kelola Buku')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Buku</div>
            <div class="admin-panel-sub">Kelola koleksi, kategori, dan stok buku ReadLab.</div>
        </div>
        <a href="{{ route('admin.buku.create') }}" class="btn-primary">+ Tambah Buku</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $i => $buku)
                    <tr>
                        <td>{{ $bukus->firstItem() + $i }}</td>
                        <td>
                            <img src="{{ $buku->cover_url }}" alt="{{ $buku->judul }}" style="width:44px;height:62px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb;" onerror="this.src='https://via.placeholder.com/44x62?text=Buku'">
                        </td>
                        <td><strong>{{ $buku->judul }}</strong></td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->kategori->nama ?? $buku->genre ?? '-' }}</td>
                        <td>{{ $buku->tahun ?? '-' }}</td>
                        <td><span class="badge badge-blue">{{ $buku->stok }}</span></td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn-outline">Edit</a>
                                <form method="POST" action="{{ route('admin.buku.destroy', $buku) }}" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="8">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
