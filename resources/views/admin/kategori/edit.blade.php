@extends('admin.layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<style>
    .form-panel { background: #3b6fa5; border-radius: 14px; padding: 24px; max-width: 560px; }
    .form-panel-title { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 20px; }
    .form-card { background: #fff; border-radius: 10px; padding: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 10px 14px; border: 1.5px solid #c8d2e6;
        border-radius: 8px; font-size: 14px; color: #1e2a3a;
        outline: none; transition: border 0.2s; font-family: inherit; background: #fff;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #3b6fa5; }
    .form-group textarea { resize: vertical; min-height: 90px; }
    .error { color: #be123c; font-size: 12px; margin-top: 4px; }
    .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px; }
    .btn-simpan {
        background: #3b6fa5; color: #fff; padding: 10px 28px;
        border: none; border-radius: 8px; font-size: 14px;
        font-weight: 600; cursor: pointer; transition: background 0.2s;
    }
    .btn-simpan:hover { background: #1a4fa0; }
    .btn-batal {
        background: #f3f4f6; color: #374151; padding: 10px 28px;
        border: none; border-radius: 8px; font-size: 14px;
        font-weight: 600; text-decoration: none; transition: background 0.2s;
    }
    .btn-batal:hover { background: #e5e7eb; }
</style>

<div class="form-panel">
    <div class="form-panel-title">Edit Kategori</div>
    <div class="form-card">
        <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Nama Kategori <span style="color:#be123c">*</span></label>
                <select name="nama" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoriOptions as $namaKategori)
                        <option value="{{ $namaKategori }}" {{ old('nama', $kategori->nama) == $namaKategori ? 'selected' : '' }}>
                            {{ $namaKategori }}
                        </option>
                    @endforeach
                </select>
                @error('nama')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div class="form-actions">
                <a href="{{ route('admin.kategori.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
