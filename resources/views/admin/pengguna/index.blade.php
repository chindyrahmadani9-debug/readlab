@extends('admin.layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Daftar Pengguna</div>
            <div class="admin-panel-sub">Pantau status akun, total pinjam, dan data pengguna ReadLab.</div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Total Pinjam</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengguna as $i => $item)
                    @php $status = $item->status ?? 'aktif'; @endphp
                    <tr>
                        <td>{{ $pengguna->firstItem() + $i }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->username }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->kecamatan }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.pengguna.status', $item) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="status-select {{ $status === 'aktif' ? 'is-active' : 'is-inactive' }}" onchange="this.form.submit()">
                                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </form>
                        </td>
                        <td><span class="badge badge-blue">{{ $item->peminjaman_count }}</span></td>
                        <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna ini beserta data terkait?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row"><td colspan="9">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-wrap">{{ $pengguna->links() }}</div>
@endsection
