@extends('admin.layouts.app')
@section('title', 'Edit Petugas')

@section('content')
@if($errors->any()) <div class="alert-error">{{ $errors->first() }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Edit Petugas</div>
            <div class="admin-panel-sub">Ubah data akun petugas perpustakaan.</div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.petugas.update', $petugas) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="detail-grid">
            <label class="detail-item">
                <div class="label">Name</div>
                <input class="value" style="width:100%;border:0;outline:0" name="name" value="{{ old('name', $petugas->name) }}" required>
            </label>
            <label class="detail-item">
                <div class="label">Email</div>
                <input class="value" style="width:100%;border:0;outline:0" type="email" name="email" value="{{ old('email', $petugas->email) }}" required>
            </label>
            <label class="detail-item">
                <div class="label">Password Baru</div>
                <input class="value" style="width:100%;border:0;outline:0" type="password" name="password" placeholder="Kosongkan jika tidak diganti">
            </label>
            <label class="detail-item">
                <div class="label">Foto</div>
                <input class="value" style="width:100%;border:0;outline:0" type="file" name="foto" accept="image/*">
            </label>
        </div>
        @if($petugas->foto)
            <div class="detail-item" style="margin-top:14px;display:inline-block;">
                <div class="label">Foto Saat Ini</div>
                <img src="{{ asset('storage/'.$petugas->foto) }}" alt="" style="width:90px;height:90px;border-radius:10px;object-fit:cover;">
            </div>
        @endif
        <div class="action-btns" style="margin-top:16px;">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.petugas.index') }}" class="btn-primary">Batal</a>
        </div>
    </form>
</div>
@endsection
