@extends('admin.layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<style>
    .panel-white { background: #3b6fa5; border-radius: 14px; padding: 24px; }
    .panel-header { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 16px; }
    .table-wrap { background: #fff; border-radius: 10px; overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    thead tr { border-bottom: 2px solid #e5e7eb; }
    thead th { padding: 12px 14px; font-size: 13px; font-weight: 700; color: #1e2a3a; text-align: left; }
    tbody tr { border-bottom: 1px solid #f0f4fb; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #f8faff; }
    tbody td { padding: 11px 14px; font-size: 13px; color: #1e2a3a; }
    .action-btns { display: flex; gap: 6px; }
    .btn-hapus {
        background: #fff; color: #be123c; border: 1.5px solid #be123c;
        padding: 5px 14px; border-radius: 6px; font-size: 12px;
        font-weight: 600; cursor: pointer; transition: all 0.15s;
    }
    .btn-hapus:hover { background: #be123c; color: #fff; }
    .empty-row td { text-align: center; padding: 40px; color: #6b7a99; }
    .panel-footer { display: flex; justify-content: flex-end; margin-top: 16px; }
    .btn-tambah {
        background: #fff; color: #3b6fa5; border: none;
        padding: 9px 20px; border-radius: 8px; font-size: 13px;
        font-weight: 700; text-decoration: none; transition: background 0.15s;
    }
    .btn-tambah:hover { background: #e0eaff; }
    .alert-success {
        background: #dcfce7; border: 1px solid #86efac;
        color: #166534; padding: 10px 16px;
        border-radius: 8px; margin-bottom: 14px; font-size: 13px;
    }
</style>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="panel-white">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;">
        <div class="panel-header" style="margin-bottom:0;">Daftar Kategori Buku</div>
        <a href="{{ route('admin.kategori.create') }}" class="btn-tambah">+ Tambah kategori</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama Kategori</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $i => $kategori)
                <tr>
                    <td>{{ $kategoris->firstItem() + $i }}</td>
                    <td>{{ $kategori->nama }}</td>
                    <td>
                        <div class="action-btns">
                            <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="3">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top:16px">{{ $kategoris->links() }}</div>
@endsection
