@extends('petugas.layouts.app')
@section('title', 'Edit Buku')

@section('content')
<style>
    .form-panel { background: #3b6fa5; border-radius: 14px; padding: 24px; }
    .form-panel-title { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 20px; }
    .form-card { background: #fff; border-radius: 10px; padding: 24px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { margin-bottom: 0; }
    .form-group.full { grid-column: 1 / -1; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 10px 14px; border: 1.5px solid #c8d2e6;
        border-radius: 8px; font-size: 14px; color: #1e2a3a;
        outline: none; transition: border 0.2s; font-family: inherit; background: #fff;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #3b6fa5; }
    .form-group textarea { resize: vertical; min-height: 80px; }
    .error { color: #be123c; font-size: 12px; margin-top: 4px; }
    .form-actions { display: flex; gap: 10px; margin-top: 20px; justify-content: flex-end; }
    .btn-simpan { background: #3b6fa5; color: #fff; padding: 10px 28px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .btn-simpan:hover { background: #1a4fa0; }
    .btn-batal { background: #f3f4f6; color: #374151; padding: 10px 28px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; }
    .btn-batal:hover { background: #e5e7eb; }
    .cover-preview { width: 60px; height: 80px; object-fit: cover; border-radius: 4px; margin-bottom: 8px; }
</style>

<div class="form-panel">
    <div class="form-panel-title">Edit Buku</div>
    <div class="form-card">
        <form method="POST" action="{{ route('petugas.buku.update', $buku) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label>Judul Buku <span style="color:#be123c">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                    @error('judul')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Penulis <span style="color:#be123c">*</span></label>
                    <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required>
                    @error('penulis')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Genre</label>
                    <input type="text" name="genre" value="{{ old('genre', $buku->genre) }}">
                </div>
                <div class="form-group">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="{{ old('tahun', $buku->tahun) }}">
                </div>
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}">
                </div>
                <div class="form-group">
                    <label>Halaman</label>
                    <input type="number" name="halaman" value="{{ old('halaman', $buku->halaman) }}">
                </div>
                <div class="form-group">
                    <label>Stok <span style="color:#be123c">*</span></label>
                    <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                    @error('stok')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Cover Buku</label>
                    @if($buku->img)
                        <img src="{{ $buku->cover_url }}" class="cover-preview"><br>
                    @endif
                    <input type="file" name="img">
                    @error('img')<div class="error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group full">
                    <label>Sinopsis</label>
                    <textarea name="sinopsis">{{ old('sinopsis', $buku->sinopsis) }}</textarea>
                </div>
            </div>
            <div class="form-actions">
                <a href="{{ route('petugas.buku.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-simpan">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
