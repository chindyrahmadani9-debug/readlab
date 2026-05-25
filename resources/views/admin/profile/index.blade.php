@extends('admin.layouts.app')
@section('title', 'Profile')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
@if($errors->any()) <div class="alert-error">{{ $errors->first() }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Profile Admin</div>
            <div class="admin-panel-sub">Ubah informasi akun admin.</div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="detail-grid">
            <label class="detail-item">
                <div class="label">Foto Profile</div>
                @if($admin->foto)
                    <img src="{{ asset('storage/'.$admin->foto) }}" alt="Foto admin" style="width:86px;height:86px;border-radius:12px;object-fit:cover;margin-bottom:10px;">
                @endif
                <input style="width:100%;border:0;outline:0" type="file" name="foto" accept="image/*">
            </label>
            <label class="detail-item">
                <div class="label">Nama</div>
                <input class="value" style="width:100%;border:0;outline:0" name="name" value="{{ old('name', $admin->name) }}" required>
            </label>
            <label class="detail-item">
                <div class="label">Email</div>
                <input class="value" style="width:100%;border:0;outline:0" type="email" name="email" value="{{ old('email', $admin->email) }}" required>
            </label>
            <label class="detail-item">
                <div class="label">Password Baru</div>
                <input class="value" style="width:100%;border:0;outline:0" type="password" name="password" placeholder="Kosongkan jika tidak diganti">
            </label>
            <div class="detail-item">
                <div class="label">Bergabung</div>
                <div class="value">{{ $admin->created_at ? $admin->created_at->format('d M Y') : '-' }}</div>
            </div>
        </div>
        <div style="margin-top:16px"><button class="btn-primary" type="submit">Simpan Profile</button></div>
    </form>
    @if($admin->foto)
        <form method="POST" action="{{ route('admin.profile.foto.destroy') }}" style="margin-top:12px;">
            @csrf
            @method('DELETE')
            <button class="btn-danger" type="submit" onclick="return confirm('Hapus foto profile admin?')">Hapus Foto Profile</button>
        </form>
    @endif
</div>
@endsection
