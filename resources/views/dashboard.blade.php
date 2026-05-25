<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>ReadLab – Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: 'Poppins', sans-serif; background: #f1f5f9; color: #333; }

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

/* ── Hero ── */
.hero {
    background: #3b6fa5; padding: 200px 0 90px; color: white;
    min-height: 520px; display: flex; align-items: center;
}
.hero-inner {
    max-width: 1100px; margin: 0 auto; padding: 0 30px;
    display: flex; align-items: center; justify-content: space-between; gap: 50px;
}
.hero-text { flex: 1; max-width: 560px; }
.hero-text h2 { font-size: 2.3rem; font-weight: 700; line-height: 1.4; margin-bottom: 18px; }
.hero-text p { font-size: 1rem; line-height: 2; opacity: .95; }
.hero-img { flex: 1; display: flex; justify-content: center; }
.hero-img img { width: 300px; max-width: 100%; }

/* ── Tentang ── */
.tentang-wrap { background: #e9ecef; padding: 40px 0 0; }
.tentang-inner { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
.tentang-inner h4 { text-align: center; font-size: 1.2rem; font-weight: 700; color: #1e293b; margin-bottom: 20px; }
.tentang-card {
    background: white; border-radius: 16px; padding: 28px 32px;
    display: flex; align-items: center; gap: 28px;
    box-shadow: 0 2px 10px rgba(0,0,0,.06);
}
.tentang-card p { font-size: .9rem; line-height: 1.85; color: #475569; flex: 1; }
.tentang-card img { width: 110px; flex-shrink: 0; }

/* ── Fitur ── */
.fitur-wrap { background: #e9ecef; padding: 40px 0; }
.fitur-inner { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
.fitur-inner h4 { text-align: center; font-size: 1.2rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
.fitur-sub { text-align: center; color: #64748b; font-size: .82rem; margin-bottom: 24px; }
.fitur-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
@media (max-width: 768px) { .fitur-grid { grid-template-columns: repeat(2, 1fr); } }
.fitur-card {
    background: white; border-radius: 14px; padding: 24px 20px; text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,.06); transition: transform .2s;
}
.fitur-card:hover { transform: translateY(-4px); }
.fitur-icon { font-size: 32px; margin-bottom: 10px; }
.fitur-title { font-size: .88rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
.fitur-desc { font-size: .76rem; color: #64748b; line-height: 1.7; }

/* ── Kategori ── */
.kategori-wrap { background: #e9ecef; padding: 0 0 32px; }
.kategori-inner { max-width: 1100px; margin: 0 auto; padding: 28px 20px 0; text-align: center; }
.kategori-inner h5 { font-size: 1.05rem; font-weight: 700; color: #1e293b; margin-bottom: 14px; }
.btn-kat {
    background: #3b6fa5; color: white; border: none; border-radius: 20px;
    padding: 8px 24px; font-size: .84rem; font-weight: 500;
    font-family: 'Poppins', sans-serif; margin: 4px; cursor: pointer; transition: .2s; opacity: .75;
}
.btn-kat:hover, .btn-kat.active { background: #2d5a8a; opacity: 1; transform: translateY(-1px); }

/* ── Koleksi ── */
.koleksi-wrap { background: white; padding: 36px 0 48px; }
.koleksi-inner { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
.koleksi-inner > h5 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 20px; text-align: center; }
.welcome-banner {
    background: linear-gradient(135deg, #3b6fa5, #2d5a8a); border-radius: 14px;
    padding: 18px 24px; color: white; display: flex; align-items: center;
    justify-content: space-between; margin-bottom: 24px;
}
.welcome-banner h6 { font-size: .9rem; font-weight: 700; margin-bottom: 3px; }
.welcome-banner p { font-size: .78rem; opacity: .85; margin: 0; }
.welcome-icon { font-size: 2.2rem; }

/* ── Books Grid ── */
.books-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
@media (max-width: 900px) { .books-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 600px) { .books-grid { grid-template-columns: repeat(2, 1fr); } }

.book-card {
    background: white; border-radius: 12px; overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,.1); transition: transform .2s, box-shadow .2s;
    display: flex; flex-direction: column; position: relative;
}
.book-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,.15); }

.btn-love {
    position: absolute; top: 10px; right: 10px; z-index: 10;
    width: 34px; height: 34px; border-radius: 50%;
    background: white; border: none; cursor: pointer;
    font-size: 18px; line-height: 34px; text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: transform .2s;
    display: flex; align-items: center; justify-content: center;
}
.btn-love:hover { transform: scale(1.2); }
.btn-love.aktif { color: #ef4444; }
.btn-love.nonaktif { color: #cbd5e1; }

.book-card-img { width: 100%; height: 200px; object-fit: cover; display: block; }
.book-card-body { padding: 10px 12px 12px; flex: 1; display: flex; flex-direction: column; }
.book-card-title {
    font-size: .78rem; font-weight: 700; color: #1e293b; margin-bottom: 2px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.book-card-author { font-size: .7rem; color: #94a3b8; margin-bottom: 6px; }
.return-alert { max-width: 1100px; margin: 12px auto 0; padding: 12px 18px; border-radius: 12px; background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; font-size: .84rem; font-weight: 600; }
.book-badge { font-size: .63rem; padding: 2px 8px; border-radius: 10px; font-weight: 600; display: inline-block; margin-bottom: 8px; }
.badge-novel   { background: #dbeafe; color: #1d4ed8; }
.badge-komik   { background: #fef9c3; color: #854d0e; }
.badge-sejarah { background: #dcfce7; color: #166534; }
.badge-umum, .badge-default { background: #e2e8f0; color: #475569; }
.book-btn-group { display: flex; gap: 6px; margin-top: auto; }
.btn-detail, .btn-pinjam {
    flex: 1; border-radius: 8px; padding: 6px 4px;
    font-size: .63rem; font-weight: 600; font-family: 'Poppins', sans-serif;
    cursor: pointer; transition: .15s; text-align: center; text-decoration: none;
    display: flex; align-items: center; justify-content: center;
}
.btn-detail { background: white; color: #3b6fa5; border: 1.5px solid #3b6fa5; }
.btn-detail:hover { background: #3b6fa5; color: white; }
.btn-pinjam { background: #3b6fa5; color: white; border: none; }
.btn-pinjam:hover { background: #2d5a8a; color: white; }

/* ── Footer ── */
.footer { background: #3b6fa5; color: white; padding: 44px 0 20px; }
.footer-inner { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
.footer h5 { font-size: .95rem; font-weight: 700; margin-bottom: 12px; }
.footer h6 { font-size: .82rem; font-weight: 600; margin-bottom: 10px; }
.footer p, .footer a { font-size: .8rem; opacity: .85; line-height: 1.8; color: white; text-decoration: none; display: block; }
.footer-divider { border-color: rgba(255,255,255,.2); margin: 24px 0 14px; }
.footer-bottom { text-align: center; font-size: .75rem; opacity: .6; }

@keyframes popIn { from { transform: scale(0.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>
</head>
<body>

{{-- ── Navbar ── --}}
<nav class="navbar-custom">
    <div class="navbar-brand-text">ReadLab</div>
    <div class="navbar-links">
        <a href="#hero">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#fitur">Fitur</a>
        <a href="#koleksi">Koleksi</a>
        <a href="#kontak">Kontak</a>
    </div>
    <div class="navbar-search">
        <svg width="14" height="14" viewBox="0 0 20 20" fill="#94a3b8">
            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
        </svg>
        <input type="text" id="searchInput" placeholder="Cari buku...">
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
            <button type="button" onclick="document.getElementById('modalLogout').style.display='flex'" class="btn-logout-sm">
                Logout
            </button>
        @else
            <a href="{{ route('login') }}" class="btn-login-nav">Login</a>
            <a href="{{ route('register') }}" class="btn-register-nav">Register</a>
        @endauth
    </div>
</nav>

{{-- ── Modal Logout ── --}}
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
                <button type="submit" style="width:100%; padding:9px; border-radius:8px; border:none; background:#ef4444; color:white; font-size:13px; font-weight:600; cursor:pointer;">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>

@if(isset($peringatanKembali) && $peringatanKembali->isNotEmpty())
<div class="return-alert">
    Waktunya pengembalian: {{ $peringatanKembali->pluck('buku.judul')->filter()->take(3)->join(', ') }}.
    Silakan ajukan pengembalian dari halaman profile atau datang ke petugas.
</div>
@endif
@endauth

{{-- ── Hero ── --}}
<section id="hero" class="hero">
    <div class="hero-inner">
        <div class="hero-text">
            <h2>Selamat Datang di<br>Perpustakaan ReadLab!</h2>
            <p>Tempat membaca, belajar, dan menemukan ilmu dengan cara yang lebih modern dan menyenangkan.</p>
        </div>
        <div class="hero-img">
            <img src="{{ asset('img/buku1.png') }}" alt="ReadLab Hero">
        </div>
    </div>
</section>

{{-- ── Tentang ── --}}
<section id="tentang" class="tentang-wrap">
    <div class="tentang-inner">
        <h4>Tentang</h4>
        <div class="tentang-card">
            <p>ReadLab adalah platform perpustakaan digital yang menyediakan berbagai koleksi buku untuk mendukung kegiatan belajar dan meningkatkan literasi secara efisien.</p>
            <img src="{{ asset('img/readlab1.png') }}" alt="ReadLab">
        </div>
    </div>
</section>

{{-- ── Fitur ── --}}
<section id="fitur" class="fitur-wrap">
    <div class="fitur-inner">
        <h4>Kenapa Pilih Kami?</h4>
        <p class="fitur-sub">Sistem perpustakaan modern dengan berbagai fitur unggulan</p>
        <div class="fitur-grid">
            <div class="fitur-card">
                <div class="fitur-icon">📚</div>
                <div class="fitur-title">Koleksi Lengkap</div>
                <div class="fitur-desc">Berbagai judul buku dari berbagai kategori tersedia untuk Anda</div>
            </div>
            <div class="fitur-card">
                <div class="fitur-icon">⚡</div>
                <div class="fitur-title">Pinjam Cepat</div>
                <div class="fitur-desc">Proses peminjaman online mudah, cepat, dan efisien</div>
            </div>
            <div class="fitur-card">
                <div class="fitur-icon">🔔</div>
                <div class="fitur-title">Notifikasi</div>
                <div class="fitur-desc">Pengingat otomatis sebelum batas waktu pengembalian buku</div>
            </div>
            <div class="fitur-card">
                <div class="fitur-icon">⭐</div>
                <div class="fitur-title">Ulasan & Rating</div>
                <div class="fitur-desc">Bagikan pengalaman membaca Anda kepada pengguna lain</div>
            </div>
            <div class="fitur-card">
                <div class="fitur-icon">📋</div>
                <div class="fitur-title">Riwayat Lengkap</div>
                <div class="fitur-desc">Lacak semua riwayat peminjaman dan pengembalian Anda</div>
            </div>
            <div class="fitur-card">
                <div class="fitur-icon">🖨️</div>
                <div class="fitur-title">Cetak Bukti</div>
                <div class="fitur-desc">Unduh dan cetak bukti peminjaman kapan saja dengan mudah</div>
            </div>
        </div>
    </div>
</section>

{{-- ── Koleksi ── --}}
<section id="koleksi">
    <div class="kategori-wrap">
        <div class="kategori-inner">
            <h5>Kategori Buku Kami</h5>
            <button class="btn-kat active" onclick="filterBuku('semua', this)">Semua</button>
            @foreach($kategori as $kat)
                <button class="btn-kat" onclick="filterBuku('{{ \Illuminate\Support\Str::slug($kat->nama) }}', this)">{{ $kat->nama }}</button>
            @endforeach
        </div>
    </div>

    <div class="koleksi-wrap">
        <div class="koleksi-inner">
            @auth
            <div class="welcome-banner">
                <div>
                    <h6>Halo, {{ Auth::user()->nama }}! 👋</h6>
                    <p>Selamat membaca di ReadLab — {{ Auth::user()->kecamatan }}</p>
                </div>
                <div class="welcome-icon">📚</div>
            </div>
            @endauth

            <h5>Koleksi Buku Kami</h5>

            <div class="books-grid" id="booksGrid">
                @foreach($buku as $b)
                @php
                    $namaKategori = $b->kategori->nama ?? $b->genre ?? 'Umum';
                    $slugKategori = \Illuminate\Support\Str::slug($namaKategori);
                @endphp
                <div class="book-card" data-genre="{{ $slugKategori }}">

                    @auth
                    <button class="btn-love {{ in_array($b->id, $favoritIds) ? 'aktif' : 'nonaktif' }}"
                            onclick="toggleFavorit(event, this, {{ $b->id }})">
                        {{ in_array($b->id, $favoritIds) ? '♥' : '♡' }}
                    </button>
                    @endauth

                    <img src="{{ $b->cover_url }}"
                         class="book-card-img"
                         onerror="this.src='https://via.placeholder.com/200x200?text=Buku'"
                         alt="{{ $b->judul }}">

                    <div class="book-card-body">
                        <div class="book-card-title">{{ $b->judul }}</div>
                        <div class="book-card-author">by {{ $b->penulis }}</div>
                        <span class="book-badge badge-{{ $slugKategori }}">{{ $namaKategori }}</span>
                        <div class="book-btn-group">
                            <a href="{{ route('detailbuku', $b->slug) }}" class="btn-detail">Detail</a>
                            @auth
                                <a href="{{ route('peminjaman', $b->slug) }}" class="btn-pinjam">Pinjam</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-pinjam">Pinjam</a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</section>

{{-- ── Footer ── --}}
<footer id="kontak" class="footer">
    <div class="footer-inner">
        <div class="row g-4">
            <div class="col-md-4">
                <h5>ReadLab</h5>
                <p>ReadLab adalah perpustakaan digital praktis untuk mencari dan membaca koleksi buku online.</p>
            </div>
            <div class="col-md-2">
                <h6>Menu</h6>
                <a href="#hero">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Fitur</a>
                <a href="#koleksi">Koleksi</a>
            </div>
            <div class="col-md-4">
                <h6>Kontak</h6>
                <p>Email: chindyrahmadani9@gmail.com</p>
                <p>No. Telp: 0887 2345 614</p>
                <p>Bogor, Jawa Barat</p>
            </div>
            <div class="col-md-2">
                <h6>Ikuti Kami</h6>
                <p>@sndidit_</p>
                <p>@d.blurwave</p>
            </div>
        </div>
        <hr class="footer-divider">
        <p class="footer-bottom">© 2024 ReadLab. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterBuku(genre, btn) {
    document.querySelectorAll('.btn-kat').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.book-card').forEach(card => {
        card.style.display = (genre === 'semua' || card.dataset.genre === genre) ? '' : 'none';
    });
}

const searchInput = document.getElementById('searchInput');
const initialSearch = new URLSearchParams(window.location.search).get('search') || '';

function applySearch(q) {
    q = q.toLowerCase();
    document.querySelectorAll('.book-card').forEach(card => {
        const judul   = card.querySelector('.book-card-title')?.textContent.toLowerCase() || '';
        const penulis = card.querySelector('.book-card-author')?.textContent.toLowerCase() || '';
        card.style.display = (judul.includes(q) || penulis.includes(q)) ? '' : 'none';
    });
}

if (searchInput) {
    searchInput.value = initialSearch;
    applySearch(initialSearch);
    if (initialSearch) document.getElementById('koleksi')?.scrollIntoView();
    searchInput.addEventListener('input', function () {
        applySearch(this.value);
    });
}

function toggleFavorit(event, btn, bukuId) {
    event.stopPropagation();
    const sudahFav = btn.classList.contains('aktif');
    if (sudahFav) {
        btn.classList.remove('aktif'); btn.classList.add('nonaktif'); btn.innerText = '♡';
    } else {
        btn.classList.remove('nonaktif'); btn.classList.add('aktif'); btn.innerText = '♥';
    }
    fetch('/favorit/toggle/' + bukuId, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(r => { if (!r.ok) throw new Error('Status: ' + r.status); return r.json(); })
    .then(d => console.log('Favorit:', d.message))
    .catch(e => {
        if (sudahFav) {
            btn.classList.add('aktif'); btn.classList.remove('nonaktif'); btn.innerText = '♥';
        } else {
            btn.classList.add('nonaktif'); btn.classList.remove('aktif'); btn.innerText = '♡';
        }
        console.error('Error:', e);
    });
}
</script>
</body>
</html>
