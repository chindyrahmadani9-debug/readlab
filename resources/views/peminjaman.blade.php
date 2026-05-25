<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Form Peminjaman – {{ $buku->judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #3b6fa5;
            min-height: 100vh;
            padding-top: 90px;
        }

        /* ── Navbar ── */
        .navbar-custom {
            position: fixed; top: 16px; left: 50%; transform: translateX(-50%);
            z-index: 1000; width: calc(100% - 40px); max-width: 1140px;
            background: white; border-radius: 50px; padding: 12px 28px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
        }
        .navbar-brand-text { font-size: 1.1rem; font-weight: 700; color: #3b6fa5; }
        .navbar-links { display: flex; align-items: center; gap: 4px; }
        .navbar-links a {
            text-decoration: none; color: #555; font-size: .82rem; font-weight: 500;
            padding: 5px 12px; border-radius: 20px; transition: .2s;
        }
        .navbar-links a:hover { color: #3b6fa5; }
        .navbar-search {
            display: flex; align-items: center; background: #f1f5f9;
            border-radius: 20px; padding: 5px 14px; gap: 6px; border: 1px solid #e2e8f0;
        }
        .navbar-search input {
            border: none; background: transparent; outline: none;
            font-size: .82rem; font-family: 'Poppins', sans-serif; width: 120px; color: #333;
        }
        .navbar-auth { display: flex; align-items: center; gap: 8px; }
        .user-badge {
            display: flex; align-items: center; gap: 8px; background: #eff6ff;
            border: 1.5px solid #bfdbfe; border-radius: 20px; padding: 5px 14px 5px 8px;
            font-size: .8rem; color: #1d4ed8; font-weight: 600;
            text-decoration: none; transition: .2s;
        }
        .user-badge:hover { background: #dbeafe; }
        .user-avatar {
            width: 26px; height: 26px; background: #3b6fa5; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: .7rem; font-weight: 700; overflow: hidden;
        }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .btn-logout-sm {
            background: #ef4444; border: none; color: white; border-radius: 20px;
            padding: 5px 14px; font-size: .78rem; font-weight: 600;
            font-family: 'Poppins', sans-serif; cursor: pointer;
        }
        .btn-logout-sm:hover { background: #dc2626; }

        /* ── Form wrap ── */
        .form-wrap {
            width: 100%; max-width: 520px;
            margin: 0 auto; padding: 24px 16px 48px;
        }

        /* ── Header form ── */
        .form-header {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 20px; color: white;
        }
        .back-btn {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.2); border: none; border-radius: 50%;
            color: white; font-size: 1.1rem;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; text-decoration: none; transition: background .2s; flex-shrink: 0;
        }
        .back-btn:hover { background: rgba(255,255,255,0.35); color: white; }
        .form-header h4 { font-size: 1.1rem; font-weight: 700; color: white; margin: 0; }

        /* ── Card form ── */
        .form-card { background: white; border-radius: 16px; padding: 28px 28px 32px; }
        .form-section-title {
            font-size: .82rem; font-weight: 700; color: #3b6fa5;
            margin-bottom: 20px; padding-bottom: 8px; border-bottom: 2px solid #e8f0fb;
        }
        .form-group { margin-bottom: 18px; }
        .form-label {
            font-size: .8rem; font-weight: 600; color: #374151;
            margin-bottom: 6px; display: block;
        }
        .form-control {
            font-family: 'Poppins', sans-serif; font-size: .82rem;
            border: 1.5px solid #d1d5db; border-radius: 8px;
            padding: 9px 12px; color: #1f2937; transition: border-color .2s; width: 100%;
        }
        .form-control:focus {
            border-color: #3b6fa5; box-shadow: 0 0 0 3px rgba(59,111,165,.12); outline: none;
        }
        .form-control:disabled { background: #f3f4f6; color: #6b7280; }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: .75rem; color: #ef4444; margin-top: 4px; display: block; }

        .btn-kirim {
            width: 100%; background: #3b6fa5; color: white; border: none;
            border-radius: 10px; padding: 12px; font-size: .9rem; font-weight: 700;
            font-family: 'Poppins', sans-serif; cursor: pointer;
            transition: background .2s, transform .1s; margin-top: 8px;
        }
        .btn-kirim:hover { background: #2d5a8a; transform: translateY(-1px); }
        .btn-kirim:disabled { background: #93b5d4; cursor: not-allowed; transform: none; }

        /* ── Popup konfirmasi (muncul saat klik Kirim) ── */
        .popup-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5); z-index: 9999;
            align-items: center; justify-content: center;
        }
        .popup-overlay.show { display: flex; }
        .popup-box {
            background: white; border-radius: 20px;
            padding: 36px 32px; text-align: center;
            max-width: 360px; width: 90%;
            animation: popIn .25s ease;
        }
        @keyframes popIn {
            from { transform: scale(.88); opacity: 0; }
            to   { transform: scale(1);  opacity: 1; }
        }

        /* Konfirmasi kirim */
        .popup-icon-wrap {
            width: 70px; height: 70px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px; font-size: 2rem;
        }
        .popup-icon-wrap.confirm { background: #eff6ff; }
        .popup-icon-wrap.success { background: #dcfce7; }

        .popup-title {
            font-size: 1.05rem; font-weight: 700; color: #1f2937; margin-bottom: 10px;
        }
        .popup-desc {
            font-size: .82rem; color: #6b7280; line-height: 1.7; margin-bottom: 8px;
        }

        /* Info buku di popup */
        .popup-buku-info {
            background: #f8fafc; border-radius: 10px;
            padding: 12px 16px; margin: 14px 0 20px; text-align: left;
        }
        .popup-buku-info .row-info {
            display: flex; justify-content: space-between;
            font-size: .78rem; padding: 4px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .popup-buku-info .row-info:last-child { border-bottom: none; }
        .popup-buku-info .row-info .lbl { color: #6b7280; }
        .popup-buku-info .row-info .val { font-weight: 600; color: #1f2937; text-align: right; max-width: 60%; }

        .popup-status {
            display: inline-flex; align-items: center; gap: 6px;
            background: #fef9c3; color: #854d0e; border-radius: 20px;
            padding: 5px 14px; font-size: .75rem; font-weight: 600; margin-bottom: 20px;
        }

        .btn-popup-primary {
            display: block; width: 100%; padding: 11px;
            background: #3b6fa5; color: white; border: none; border-radius: 10px;
            font-size: .88rem; font-weight: 700; font-family: 'Poppins', sans-serif;
            cursor: pointer; text-decoration: none; transition: background .2s; margin-bottom: 8px;
        }
        .btn-popup-primary:hover { background: #2d5a8a; color: white; }
        .btn-popup-primary:disabled { background: #93b5d4; cursor: not-allowed; }

        .btn-popup-secondary {
            display: block; width: 100%; padding: 10px;
            background: #f1f5f9; color: #475569; border: none; border-radius: 10px;
            font-size: .85rem; font-weight: 600; font-family: 'Poppins', sans-serif;
            cursor: pointer; text-decoration: none; transition: background .2s;
        }
        .btn-popup-secondary:hover { background: #e2e8f0; color: #475569; }

        /* Loading spinner */
        .spinner {
            display: inline-block; width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: white; border-radius: 50%;
            animation: spin .7s linear infinite; vertical-align: middle; margin-right: 6px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

{{-- ── Navbar ── --}}
<nav class="navbar-custom">
    <div class="navbar-brand-text">ReadLab</div>
    <div class="navbar-links">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <a href="{{ route('dashboard') }}#tentang">Tentang</a>
        <a href="{{ route('dashboard') }}#fitur">Fitur</a>
        <a href="{{ route('dashboard') }}#koleksi">Koleksi</a>
        <a href="{{ route('dashboard') }}#kontak">Kontak</a>
    </div>
    <div class="navbar-search">
        <svg width="14" height="14" viewBox="0 0 20 20" fill="#94a3b8">
            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
        </svg>
        <input type="text" id="searchInput" placeholder="Cari buku...">
    </div>
    <div class="navbar-auth">
        <a href="{{ route('profile') }}" class="user-badge">
            <div class="user-avatar">
                @if(Auth::user()->foto_url)
                    <img src="{{ Auth::user()->foto_url }}" alt="Foto profile">
                @else
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                @endif
            </div>
            {{ Auth::user()->nama }}
        </a>
        <button type="button" onclick="document.getElementById('modalLogout').style.display='flex'" class="btn-logout-sm">
            Logout
        </button>
    </div>
</nav>

{{-- ── Modal Logout ── --}}
<div id="modalLogout" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; width:100%; max-width:320px; padding:28px 24px; text-align:center; margin:0 16px;">
        <p style="font-size:15px; font-weight:600; color:#1e293b; margin:0 0 8px;">Keluar dari akun?</p>
        <p style="font-size:13px; color:#94a3b8; margin:0 0 24px;">Kamu akan keluar dari akun <strong style="color:#1e293b;">{{ Auth::user()->nama }}</strong>.</p>
        <div style="display:flex; gap:10px;">
            <button onclick="document.getElementById('modalLogout').style.display='none'"
                style="flex:1; padding:9px; border-radius:8px; border:1.5px solid #e2e8f0; background:white; color:#475569; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; cursor:pointer;">Batal</button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1; margin:0;">
                @csrf
                <button type="submit" style="width:100%; padding:9px; border-radius:8px; border:none; background:#ef4444; color:white; font-size:13px; font-weight:600; cursor:pointer;">Ya, Keluar</button>
            </form>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════
     POPUP 1 — Konfirmasi sebelum kirim (muncul saat klik tombol)
════════════════════════════════════════════════════ --}}
<div class="popup-overlay" id="popupKonfirmasi">
    <div class="popup-box">
        <div class="popup-icon-wrap confirm">📋</div>
        <div class="popup-title">Konfirmasi Peminjaman</div>
        <div class="popup-desc">Periksa kembali detail peminjaman sebelum dikirim.</div>

        <div class="popup-buku-info">
            <div class="row-info">
                <span class="lbl">Nama Peminjam</span>
                <span class="val">{{ Auth::user()->nama }}</span>
            </div>
            <div class="row-info">
                <span class="lbl">Judul Buku</span>
                <span class="val">{{ $buku->judul }}</span>
            </div>
            <div class="row-info">
                <span class="lbl">Kategori</span>
                <span class="val">{{ ucfirst($buku->genre) }}</span>
            </div>
            <div class="row-info">
                <span class="lbl">Tanggal Pinjam</span>
                <span class="val" id="preview-pinjam">—</span>
            </div>
            <div class="row-info">
                <span class="lbl">Tanggal Kembali</span>
                <span class="val" id="preview-kembali">—</span>
            </div>
        </div>

        <button class="btn-popup-primary" id="btnKirimFinal" onclick="submitForm()">
            ✓ Ya, Kirim Sekarang
        </button>
        <button class="btn-popup-secondary" onclick="tutupKonfirmasi()">
            Batalkan
        </button>
    </div>
</div>

<div id="toastSukses" style="
    position: fixed;
    top: 110px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    background: white;
    border-radius: 50px;
    padding: 12px 20px;
    display: none;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    font-family: 'Poppins', sans-serif;
    font-size: .82rem;
    font-weight: 600;
    color: #15803d;
    white-space: nowrap;
    animation: slideUp .3s ease;
">
    <div style="width:24px;height:24px;background:#22c55e;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none">
            <path d="M5 12.5l4.5 4.5 9.5-9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    Formulir berhasil dikirim!
    <a href="{{ route('profile') }}" style="
        color: #3b6fa5;
        font-size: .75rem;
        font-weight: 600;
        text-decoration: none;
        background: #eff6ff;
        border-radius: 20px;
        padding: 4px 12px;
        transition: background .2s;
    " onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
        Lihat Status Pinjam →
    </a>
</div>

<style>
@keyframes slideUp {
    from { opacity: 0; transform: translateX(-50%) translateY(12px); }
    to   { opacity: 1; transform: translateX(-50%) translateY(0); }
}
</style>

{{-- Tampilkan popup sukses jika ada session --}}
@if(session('popup_sukses'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('popupSukses').classList.add('show');
    });
</script>
@endif

{{-- ── Form ── --}}
<div class="form-wrap">
    <div class="form-header">
        <a href="{{ route('detailbuku', $buku->slug) }}" class="back-btn">←</a>
        <h4>Form Peminjaman Buku</h4>
    </div>

    <div class="form-card">
        <div class="form-section-title">Informasi Peminjaman</div>

        @if($errors->any())
        <div style="background:#fef2f2; border:1px solid #fca5a5; border-radius:8px; padding:12px 14px; margin-bottom:18px; font-size:.8rem; color:#b91c1c;">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form id="formPeminjaman" action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <input type="hidden" name="buku_id" value="{{ $buku->id }}">

            <div class="form-group">
                <label class="form-label">Nama Peminjam</label>
                <input type="text" class="form-control" value="{{ Auth::user()->nama }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Judul Buku</label>
                <input type="text" class="form-control" value="{{ $buku->judul }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Kategori Buku</label>
                <input type="text" class="form-control" value="{{ ucfirst($buku->genre) }}" disabled>
            </div>

            {{-- Tanggal berdampingan --}}
            <div style="display:flex; gap:12px;">
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" id="inputPinjam" name="tanggal_pinjam"
                           class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}" required>
                    @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="flex:1;">
                    <label class="form-label">Tanggal Pengembalian</label>
                    <input type="date" id="inputKembali" name="tanggal_kembali"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror"
                           value="{{ old('tanggal_kembali') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Tombol — intercept submit via JS --}}
            <button type="button" class="btn-kirim" id="btnKirim" onclick="tampilKonfirmasi()">
                Kirim Form Peminjaman
            </button>
        </form>
    </div>
</div>

<script>
    /* ── Sinkron min tanggal kembali ── */
    document.getElementById('inputPinjam').addEventListener('change', function () {
        const tglPinjam    = this.value;
        const inputKembali = document.getElementById('inputKembali');
        if (tglPinjam) {
            const min = new Date(tglPinjam);
            min.setDate(min.getDate() + 1);
            inputKembali.min = min.toISOString().split('T')[0];
            if (inputKembali.value && inputKembali.value <= tglPinjam) inputKembali.value = '';
        }
    });

    /* ── Format tanggal ke Indonesia ── */
    function formatTanggal(val) {
        if (!val) return '—';
        const [y, m, d] = val.split('-');
        const bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        return d + ' ' + bulan[parseInt(m) - 1] + ' ' + y;
    }

    /* ── Tampilkan popup konfirmasi ── */
    function tampilKonfirmasi() {
        const form     = document.getElementById('formPeminjaman');
        const pinjam   = document.getElementById('inputPinjam').value;
        const kembali  = document.getElementById('inputKembali').value;

        /* Validasi native HTML5 dulu */
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        /* Isi preview di popup */
        document.getElementById('preview-pinjam').textContent  = formatTanggal(pinjam);
        document.getElementById('preview-kembali').textContent = formatTanggal(kembali);

        /* Tampilkan popup */
        document.getElementById('popupKonfirmasi').classList.add('show');
    }

    /* ── Tutup popup konfirmasi ── */
    function tutupKonfirmasi() {
        document.getElementById('popupKonfirmasi').classList.remove('show');
    }

    function submitForm() {
    const btn = document.getElementById('btnKirimFinal');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Mengirim...';

    setTimeout(function () {
        document.getElementById('popupKonfirmasi').classList.remove('show');
        const toast = document.getElementById('toastSukses');
        toast.style.display = 'flex';
        setTimeout(function () {
            document.getElementById('formPeminjaman').submit();
        }, 3000);
    }, 800);
}

    /* ── Tutup popup jika klik area gelap ── */
    document.getElementById('popupKonfirmasi').addEventListener('click', function (e) {
        if (e.target === this) tutupKonfirmasi();
    });

    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                window.location.href = '{{ route('dashboard') }}?search=' + encodeURIComponent(this.value.trim()) + '#koleksi';
            }
        });
    }
</script>
</body>
</html>
