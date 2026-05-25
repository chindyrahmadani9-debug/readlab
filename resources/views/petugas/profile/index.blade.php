@extends('petugas.layouts.app')
@section('title', 'Profile')

@section('content')
@if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
@if($errors->any()) <div class="alert-error">{{ $errors->first() }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Profile Petugas</div>
            <div class="admin-panel-sub">Ubah informasi akun petugas.</div>
        </div>
    </div>
    <form method="POST" action="{{ route('petugas.profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="detail-grid">
            <label class="detail-item">
                <div class="label">Foto Profile</div>
                @if($petugas->foto)
                    <img src="{{ asset('storage/'.$petugas->foto) }}" alt="Foto petugas" style="width:86px;height:86px;border-radius:12px;object-fit:cover;margin-bottom:10px;">
                @endif
                <input style="width:100%;border:0;outline:0" type="file" name="foto" accept="image/*">
            </label>
            <label class="detail-item"><div class="label">Nama</div><input class="value" style="width:100%;border:0;outline:0" name="name" value="{{ old('name', $petugas->name) }}" required></label>
            <label class="detail-item"><div class="label">Email</div><input class="value" style="width:100%;border:0;outline:0" type="email" name="email" value="{{ old('email', $petugas->email) }}" required></label>
            <label class="detail-item"><div class="label">Password Baru</div><input class="value" style="width:100%;border:0;outline:0" type="password" name="password" placeholder="Kosongkan jika tidak diganti"></label>
        </div>
        <div style="margin-top:16px"><button class="btn-primary" type="submit">Simpan Profile</button></div>
    </form>
</div>
@endsection
