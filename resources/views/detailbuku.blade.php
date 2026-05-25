<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>ReadLab – {{ $buku->judul }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: 'Poppins', sans-serif; background: #3b6fa5; min-height: 100vh; color: #333; }

/* ── Navbar (sama persis dengan dashboard) ── */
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
.btn-login-nav {
    background: transparent; border: 1.5px solid #3b6fa5; color: #3b6fa5;
    border-radius: 20px; padding: 5px 18px; font-size: .8rem; font-weight: 600;
    font-family: 'Poppins', sans-serif; cursor: pointer; text-decoration: none; transition: .2s;
}
.btn-login-nav:hover { background: #3b6fa5; color: white; }
.btn-register-nav {
    background: #3b6fa5; border: none; color: white; border-radius: 20px;
    padding: 5px 18px; font-size: .8rem; font-weight: 600;
    font-family: 'Poppins', sans-serif; cursor: pointer; text-decoration: none; transition: .2s;
}
.btn-register-nav:hover { background: #2d5a8a; color: white; }
.user-badge {
    display: flex; align-items: center; gap: 8px; background: #eff6ff;
    border: 1.5px solid #bfdbfe; border-radius: 20px; padding: 5px 14px 5px 8px;
    font-size: .8rem; color: #1d4ed8; font-weight: 600; cursor: pointer;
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
    font-family: 'Poppins', sans-serif; cursor: pointer; transition: background .2s;
}
.btn-logout-sm:hover { background: #dc2626; }

/* ── Page content ── */
.page-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 100px 24px 48px;
}

/* Tombol kembali */
.btn-back {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.15); color: white; border-radius: 20px;
    padding: 7px 18px; font-size: .82rem; font-weight: 600;
    text-decoration: none; transition: .2s; margin-bottom: 20px;
    border: none; cursor: pointer;
}
.btn-back:hover { background: rgba(255,255,255,.25); color: white; }

/* ── Book Detail Card ── */
.book-detail-card {
    background: rgba(255,255,255,.1);
    border-radius: 20px;
    padding: 36px 40px 40px;
    margin-bottom: 24px;
}
.book-detail-inner { display: flex; gap: 36px; align-items: flex-start; }

/* Cover buku */
.book-cover { flex-shrink: 0; width: 180px; }
.book-cover img {
    width: 180px; height: 250px; object-fit: cover; border-radius: 10px;
    box-shadow: 0 10px 28px rgba(0,0,0,.35); display: block;
}
.book-cover-placeholder {
    width: 180px; height: 250px; border-radius: 10px;
    display: none; align-items: center; justify-content: center;
    font-size: 2rem; font-weight: 700; color: white;
    box-shadow: 0 10px 28px rgba(0,0,0,.35);
}

/* Info buku */
.book-info { flex: 1; color: white; }
.book-info h2 { font-size: 1.6rem; font-weight: 700; margin-bottom: 10px; line-height: 1.3; }

.rating-row { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
.stars { color: #f59e0b; font-size: 1.1rem; letter-spacing: 2px; }
.rating-num { font-size: 1rem; font-weight: 700; }

.stok-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.15); border-radius: 20px;
    padding: 4px 12px; font-size: .75rem; font-weight: 600;
    margin-bottom: 16px;
}
.stok-badge.habis { background: rgba(239,68,68,.25); color: #fca5a5; }
.stok-badge.tersedia { background: rgba(34,197,94,.2); color: #86efac; }

.sinopsis { font-size: .88rem; line-height: 1.85; color: rgba(255,255,255,.92); margin-bottom: 20px; }

.book-meta {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 4px 24px; margin-bottom: 24px;
}
.book-meta p { font-size: .82rem; color: rgba(255,255,255,.88); margin-bottom: 4px; }
.book-meta p strong { color: white; }

/* Tombol aksi */
.action-row { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }

.btn-pinjam-detail {
    background: white; color: #3b6fa5; border: none; border-radius: 20px;
    padding: 10px 32px; font-size: .9rem; font-weight: 700; cursor: pointer;
    transition: .2s; text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    height: 44px; display: flex; align-items: center; white-space: nowrap;
}
.btn-pinjam-detail:hover { background: #eff6ff; color: #3b6fa5; transform: translateY(-1px); }
.btn-pinjam-detail:disabled,
.btn-pinjam-detail.disabled {
    background: rgba(255,255,255,.3); color: rgba(255,255,255,.6);
    cursor: not-allowed; transform: none; box-shadow: none;
}

/* Tombol favorit di detail */
.btn-fav-detail {
    width: 44px; height: 44px;
    background: rgba(255,255,255,.2); border: 2px solid white;
    border-radius: 50%; color: white; font-size: 1.3rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: .3s; flex-shrink: 0;
}
.btn-fav-detail:hover { background: white; color: #ef4444; }
.btn-fav-detail.aktif { background: #ef4444; border-color: #ef4444; color: white; }

/* ── Alert error/success di halaman ── */
.page-alert {
    border-radius: 10px; padding: 10px 16px; font-size: .82rem;
    font-weight: 500; margin-bottom: 16px;
}
.page-alert.error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
.page-alert.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

/* ── Ulasan card (putih, seperti card di dashboard) ── */
.ulasan-card {
    background: white; border-radius: 20px; padding: 28px 32px;
    box-shadow: 0 4px 20px rgba(0,0,0,.1);
}
.ulasan-card h5 { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 20px; }

.ulasan-item {
    display: flex; gap: 14px; padding: 14px 0;
    border-bottom: 1px solid #f1f5f9;
}
.ulasan-item:last-child { border-bottom: none; padding-bottom: 0; }

.ulasan-avatar {
    width: 42px; height: 42px; background: #e2e8f0; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #64748b; font-size: 1.1rem; flex-shrink: 0; font-weight: 700;
}

.ulasan-body { flex: 1; }
.ulasan-name { font-size: .88rem; font-weight: 700; color: #1e293b; margin-bottom: 2px; }
.ulasan-stars { color: #f59e0b; font-size: .78rem; letter-spacing: 1px; margin-bottom: 4px; }
.ulasan-teks { font-size: .82rem; color: #475569; line-height: 1.65; margin: 0; }

.ulasan-empty {
    text-align: center; padding: 28px; color: #94a3b8; font-size: .85rem;
}

/* ── Modal Logout (sama dengan dashboard) ── */
@keyframes popIn {
    from { transform: scale(0.92); opacity: 0; }
    to   { transform: scale(1); opacity: 1; }
}

/* Responsive */
@media (max-width: 768px) {
    .navbar-links { display: none; }
    .book-detail-inner { flex-direction: column; align-items: center; gap: 24px; text-align: center; }
    .book-cover, .book-cover img, .book-cover-placeholder { width: 150px; }
    .book-cover img, .book-cover-placeholder { height: 210px; }
    .book-meta { grid-template-columns: 1fr; }
    .book-info h2 { font-size: 1.3rem; }
    .action-row { justify-content: center; }
}
</style>
</head>
<body>

{{-- ── Navbar (sama persis dengan dashboard) ── --}}
<nav class="navbar-custom">
    <div class="navbar-brand-text">ReadLab</div>
    <div class="navbar-links">
        <a href="{{ route('dashboard') }}#hero">Beranda</a>
        <a href="{{ route('dashboard') }}#tentang">Tentang</a>
        <a href="{{ route('dashboard') }}#fitur">Fitur</a>
        <a href="{{ route('dashboard') }}#koleksi">Koleksi</a>
        <a href="{{ route('dashboard') }}#kontak">Kontak</a>
    </div>
    <div class="navbar-search">
        <svg width="14" height="14" viewBox="0 0 20 20" fill="#94a3b8">
            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
        </svg>
        <input type="text" placeholder="Cari buku..." id="searchInput">
    </div>
    <div class="navbar-auth">
        @auth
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
            <button type="button"
                    onclick="document.getElementById('modalLogout').style.display='flex'"
                    class="btn-logout-sm">
                Logout
            </button>
        @else
            <a href="{{ route('login') }}" class="btn-login-nav">Login</a>
            <a href="{{ route('register') }}" class="btn-register-nav">Register</a>
        @endauth
    </div>
</nav>

{{-- ── Modal Logout (sama persis dengan dashboard) ── --}}
@auth
<div id="modalLogout" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; width:100%; max-width:320px; padding:28px 24px; text-align:center; margin:0 16px; animation:popIn .2s ease;">
        <p style="font-size:15px; font-weight:600; color:#1e293b; margin:0 0 8px;">Keluar dari akun?</p>
        <p style="font-size:13px; color:#94a3b8; margin:0 0 24px;">
            Kamu akan keluar dari akun <strong style="color:#1e293b;">{{ Auth::user()->nama }}</strong>.
        </p>
        <div style="display:flex; gap:10px;">
            <button onclick="document.getElementById('modalLogout').style.display='none'"
                    style="flex:1; padding:9px; border-radius:8px; border:1.5px solid #e2e8f0; background:white; color:#475569; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; cursor:pointer;">
                Batal
            </button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1; margin:0;">
                @csrf
                <button type="submit"
                        style="width:100%; padding:9px; border-radius:8px; border:none; background:#ef4444; color:white; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; cursor:pointer;">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>
@endauth

{{-- ── Konten ── --}}
<div class="page-wrap">

    {{-- Alert session --}}
    @if(session('error'))
    <div class="page-alert error">⚠ {{ session('error') }}</div>
    @endif
    @if(session('success'))
    <div class="page-alert success">✅ {{ session('success') }}</div>
    @endif

    {{-- Tombol kembali --}}
    <a href="{{ route('dashboard') }}#koleksi" class="btn-back">← Kembali ke Koleksi</a>

    {{-- ── Detail Buku ── --}}
    <div class="book-detail-card">
        <div class="book-detail-inner">

            {{-- Cover --}}
            <div class="book-cover">
                <img src="{{ $buku->cover_url }}"
                     alt="{{ $buku->judul }}"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                <div class="book-cover-placeholder" style="background:{{ $buku->warna ?? '#3b6fa5' }}">
                    {{ $buku->kode ?? '📕' }}
                </div>
            </div>

            {{-- Info --}}
            <div class="book-info">
                <h2>{{ $buku->judul }}</h2>

                {{-- Rating --}}
                <div class="rating-row">
                    @php
                        $rating = (float) $buku->rating;
                        $full   = floor($rating);
                        $half   = ($rating - $full) >= 0.5;
                    @endphp
                    <span class="stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $full ? '★' : ($half && $i == $full+1 ? '★' : '☆') }}
                        @endfor
                    </span>
                    <span class="rating-num">{{ $buku->rating }}</span>
                </div>

                {{-- Stok --}}
                <div class="stok-badge {{ $buku->stok > 0 ? 'tersedia' : 'habis' }}">
                    {{ $buku->stok > 0 ? '✓ Tersedia (' . $buku->stok . ' buku)' : '✗ Stok Habis' }}
                </div>

                <p class="sinopsis">{{ $buku->sinopsis }}</p>

                <div class="book-meta">
                    <p><strong>Penulis</strong> : {{ $buku->penulis }}</p>
                    <p><strong>Penerbit</strong> : {{ $buku->penerbit ?? '-' }}</p>
                    <p><strong>Tahun Terbit</strong> : {{ $buku->tahun ?? '-' }}</p>
                    <p><strong>Halaman</strong> : {{ $buku->halaman ?? '-' }} hlm</p>
                    <p><strong>ISBN</strong> : {{ $buku->isbn ?? '-' }}</p>
                </div>

                {{-- Tombol aksi --}}
                <div class="action-row">
                    @auth
                        @if($buku->stok > 0)
                            <a href="{{ route('peminjaman', $buku->slug) }}" class="btn-pinjam-detail">
                                Pinjam Buku Ini
                            </a>
                        @else
                            <span class="btn-pinjam-detail disabled">Stok Habis</span>
                        @endif

                        {{-- Tombol Favorit --}}
                        <button class="btn-fav-detail {{ in_array($buku->id, $favoritIds ?? []) ? 'aktif' : '' }}"
                                id="btnFav"
                                onclick="toggleFavoritDetail({{ $buku->id }})">
                            {{ in_array($buku->id, $favoritIds ?? []) ? '♥' : '♡' }}
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn-pinjam-detail">
                            Pinjam Buku Ini
                        </a>
                        <a href="{{ route('login') }}" class="btn-fav-detail">♡</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- ── Ulasan Pembaca ── --}}
    <div class="ulasan-card">
        <h5>⭐ Ulasan Pembaca</h5>

        @php $ulasanList = $buku->ulasan()->with('user')->latest()->get(); @endphp

        @if($ulasanList->isEmpty())
            <div class="ulasan-empty">
                <div style="font-size:2rem;margin-bottom:8px;">💬</div>
                Belum ada ulasan untuk buku ini.
            </div>
        @else
            @foreach($ulasanList as $u)
            <div class="ulasan-item">
                <div class="ulasan-avatar">
                    {{ strtoupper(substr($u->user->nama ?? 'U', 0, 1)) }}
                </div>
                <div class="ulasan-body">
                    <div class="ulasan-name">{{ $u->user->nama ?? 'Pengguna' }}</div>
                    <div class="ulasan-stars">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $u->rating ? '★' : '☆' }}
                        @endfor
                    </div>
                    <p class="ulasan-teks">{{ $u->isi_ulasan }}</p>
                </div>
            </div>
            @endforeach
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Toggle favorit di halaman detail ──
function toggleFavoritDetail(bukuId) {
    const btn = document.getElementById('btnFav');
    const sudahFav = btn.classList.contains('aktif');

    // Update UI langsung
    if (sudahFav) {
        btn.classList.remove('aktif');
        btn.innerText = '♡';
    } else {
        btn.classList.add('aktif');
        btn.innerText = '♥';
    }

    fetch('/favorit/toggle/' + bukuId, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => { if (!r.ok) throw new Error('gagal'); return r.json(); })
    .catch(() => {
        // Rollback jika gagal
        if (sudahFav) { btn.classList.add('aktif'); btn.innerText = '♥'; }
        else { btn.classList.remove('aktif'); btn.innerText = '♡'; }
    });
}

// Tutup modal dengan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const m = document.getElementById('modalLogout');
        if (m) m.style.display = 'none';
    }
});

// Tutup modal klik backdrop
const modalLogout = document.getElementById('modalLogout');
if (modalLogout) {
    modalLogout.addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });
}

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
