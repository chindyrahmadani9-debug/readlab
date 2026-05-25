@extends('admin.layouts.app')
@section('title', 'Kelola Petugas')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Petugas</div>
            <div class="admin-panel-sub">Admin dapat menambah dan menghapus akun petugas.</div>
        </div>
        <a href="{{ route('admin.petugas.create') }}" class="btn-primary">+ Tambah Petugas</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $i => $item)
                    <tr>
                        <td>{{ $petugas->firstItem() + $i }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}" alt="" style="width:42px;height:42px;border-radius:50%;object-fit:cover;">
                            @else
                                <span class="badge badge-gray">-</span>
                            @endif
                        </td>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.petugas.destroy', $item) }}" onsubmit="return confirm('Hapus petugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="6">Belum ada petugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrap">{{ $petugas->links() }}</div>
@endsection
