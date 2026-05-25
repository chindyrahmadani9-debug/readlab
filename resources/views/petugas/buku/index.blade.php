@extends('petugas.layouts.app')
@section('title', 'Kelola Buku')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Buku</div>
            <div class="admin-panel-sub">Petugas dapat menambah, mengedit, dan menghapus koleksi buku.</div>
        </div>
        <a href="{{ route('petugas.buku.create') }}" class="btn-primary">+ Tambah Buku</a>
    </div>
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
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
                        <td><strong>{{ $buku->judul }}</strong></td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->kategori->nama ?? $buku->genre ?? '-' }}</td>
                        <td>{{ $buku->tahun ?? '-' }}</td>
                        <td><span class="badge badge-blue">{{ $buku->stok }}</span></td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('petugas.buku.edit', $buku) }}" class="btn-outline">Edit</a>
                                <form method="POST" action="{{ route('petugas.buku.destroy', $buku) }}" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="7">Belum ada data buku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrap">{{ $bukus->links() }}</div>
@endsection
