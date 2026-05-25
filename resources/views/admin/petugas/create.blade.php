@extends('admin.layouts.app')
@section('title', 'Tambah Petugas')

@section('content')
@if($errors->any()) <div class="alert-error">{{ $errors->first() }}</div> @endif

<div class="admin-panel">
    <div class="admin-panel-header">
        <div>
            <div class="admin-panel-title">Tambah Petugas</div>
            <div class="admin-panel-sub">Isi form akun petugas perpustakaan.</div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.petugas.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="detail-grid">
            <label class="detail-item">
                <div class="label">Name</div>
                <input class="value" style="width:100%;border:0;outline:0" name="name" value="{{ old('name', 'Catherina') }}" required>
            </label>
            <label class="detail-item">
                <div class="label">Email</div>
                <input class="value" style="width:100%;border:0;outline:0" type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label class="detail-item">
                <div class="label">Password</div>
                <input class="value" style="width:100%;border:0;outline:0" type="password" name="password" required>
            </label>
            <label class="detail-item">
                <div class="label">Foto</div>
                <input class="value" style="width:100%;border:0;outline:0" type="file" name="foto" accept="image/*">
            </label>
        </div>
        <div class="action-btns" style="margin-top:16px;">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.petugas.index') }}" class="btn-primary">Batal</a>
        </div>
    </form>
</div>
@endsection
