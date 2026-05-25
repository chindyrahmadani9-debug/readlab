<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ReadLab – Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: #3b6fa5; min-height: 100vh; padding-top: 110px; padding-bottom: 48px; }

        /* Navbar */
        .navbar-custom {
            position: fixed; top: 16px; left: 50%; transform: translateX(-50%);
            z-index: 1000; width: calc(100% - 40px); max-width: 1140px;
            background: white; border-radius: 50px; padding: 12px 28px;
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
        }
        .navbar-brand-text { font-size: 1.1rem; font-weight: 700; color: #3b6fa5; }
        .navbar-links { display: flex; align-items: center; gap: 4px; }
        .navbar-links a { text-decoration: none; color: #555; font-size: .82rem; font-weight: 500; padding: 5px 12px; border-radius: 20px; transition: .2s; }
        .navbar-links a:hover { color: #3b6fa5; }
        .navbar-search { display: flex; align-items: center; background: #f1f5f9; border-radius: 20px; padding: 5px 14px; gap: 6px; border: 1px solid #e2e8f0; }
        .navbar-search input { border: none; background: transparent; outline: none; font-size: .82rem; font-family: 'Poppins', sans-serif; width: 120px; color: #333; }
        .navbar-auth { display: flex; align-items: center; gap: 8px; }
        .user-badge { display: flex; align-items: center; gap: 8px; background: #eff6ff; border: 1.5px solid #bfdbfe; border-radius: 20px; padding: 5px 14px 5px 8px; font-size: .8rem; color: #1d4ed8; font-weight: 600; text-decoration: none; transition: .2s; }
        .user-badge:hover { background: #dbeafe; }
        .user-avatar { width: 26px; height: 26px; background: #3b6fa5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: .7rem; font-weight: 700; overflow: hidden; }
        .user-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .btn-logout-sm { background: #ef4444; border: none; color: white; border-radius: 20px; padding: 5px 14px; font-size: .78rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; }
        .btn-logout-sm:hover { background: #dc2626; }

        /* Layout */
        .main-content { max-width: 860px; margin: 0 auto; padding: 0 20px; }

        /* Profile Card */
        .profile-card { background: white; border-radius: 20px; padding: 32px 36px; display: flex; align-items: center; gap: 36px; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(0,0,0,.12); }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; flex-shrink: 0; background: linear-gradient(135deg, #3b6fa5, #1e56a0); display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700; color: white; border: 5px solid #e8f0fb; box-shadow: 0 4px 14px rgba(59,111,165,.25); overflow:hidden; }
        .profile-avatar img { width:100%; height:100%; object-fit:cover; }
        .profile-info { flex: 1; }
        .profile-top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
        .btn-edit-profile { background:#eff6ff; color:#3b6fa5; border:1.5px solid #bfdbfe; border-radius:20px; padding:6px 14px; font-size:.76rem; font-weight:700; text-decoration:none; cursor:pointer; }
        .edit-profile-form { display:none; background:white; border-radius:16px; padding:20px; margin-bottom:24px; box-shadow:0 8px 24px rgba(0,0,0,.12); }
        .edit-profile-form.active { display:block; }
        .edit-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .edit-field label { display:block; color:#64748b; font-size:.74rem; font-weight:700; margin-bottom:5px; }
        .edit-field input, .edit-field select { width:100%; border:1.5px solid #e2e8f0; border-radius:10px; padding:10px 12px; font-family:'Poppins',sans-serif; font-size:.84rem; outline:0; background:#fff; }
        .edit-field input:focus, .edit-field select:focus { border-color:#3b6fa5; }
        .btn-save-profile { background:#3b6fa5; color:white; border:0; border-radius:10px; padding:10px 18px; font-size:.82rem; font-weight:700; margin-top:14px; cursor:pointer; }
        .profile-name { font-size: 1.2rem; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
        .profile-username { font-size: .82rem; color: #94a3b8; margin-bottom: 16px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 24px; }
        .info-row { display: flex; align-items: center; gap: 8px; font-size: .83rem; }
        .info-row i { color: #3b6fa5; font-size: .95rem; flex-shrink: 0; }
        .info-row .lbl { color: #94a3b8; min-width: 72px; }
        .info-row .val { color: #1e293b; font-weight: 600; }

        /* Section header */
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
        .section-title { font-size: 1rem; font-weight: 700; color: white; display: flex; align-items: center; gap: 8px; }
        .btn-tambah { background: rgba(255,255,255,.15); color: white; border: 1.5px solid rgba(255,255,255,.4); border-radius: 20px; padding: 5px 16px; font-size: .78rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; text-decoration: none; display: flex; align-items: center; gap: 4px; transition: .2s; }
        .btn-tambah:hover { background: rgba(255,255,255,.25); color: white; }

        /* Koleksi */
        .koleksi-wrap { background: white; border-radius: 16px; padding: 20px; margin-bottom: 8px; min-height: 100px; }
        .koleksi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; }
        .fav-card { border-radius: 12px; overflow: hidden; background: white; box-shadow: 0 2px 10px rgba(0,0,0,.07); transition: .2s; }
        .fav-card:hover { box-shadow: 0 5px 16px rgba(0,0,0,.12); transform: translateY(-2px); }
        .fav-thumb { width: 100%; height: 140px; overflow: hidden; background: #e8f0fb; }
        .fav-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .fav-card-body { padding: 8px 10px 10px; }
        .fav-card-title { font-size: .75rem; font-weight: 700; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-bottom: 2px; }
        .fav-card-author { font-size: .67rem; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-bottom: 8px; }
        .fav-card-actions { display: flex; gap: 6px; }
        .btn-detail-fav { flex: 1; text-align: center; padding: 5px; background: #3b6fa5; color: white; border-radius: 8px; font-size: .68rem; font-weight: 600; text-decoration: none; transition: .2s; }
        .btn-detail-fav:hover { background: #2d5a8a; color: white; }
        .btn-hapus-fav { width: 28px; height: 28px; border-radius: 8px; background: #fee2e2; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #ef4444; font-size: .75rem; flex-shrink: 0; transition: .2s; }
        .btn-hapus-fav:hover { background: #fca5a5; }
        .btn-hapus-abs { position: absolute; top: 6px; right: 6px; width: 28px; height: 28px; border-radius: 50%; background: white; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 6px rgba(0,0,0,.15); color: #ef4444; font-size: .8rem; transition: .2s; }
        .btn-hapus-abs:hover { background: #fee2e2; }
        .koleksi-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 32px 0; color: #94a3b8; text-align: center; }
        .koleksi-empty img { width: 80px; opacity: .4; margin-bottom: 10px; }
        .koleksi-empty p { font-size: .82rem; margin-bottom: 12px; }
        .btn-tambah-koleksi { background: #3b6fa5; color: white; border: none; border-radius: 20px; padding: 7px 20px; font-size: .78rem; font-weight: 600; font-family: 'Poppins', sans-serif; cursor: pointer; text-decoration: none; transition: .2s; }
        .btn-tambah-koleksi:hover { background: #2d5a8a; color: white; }

        /* Tabs */
        .tabs-wrap { display: flex; margin: 28px 0 0; border-bottom: 2px solid rgba(255,255,255,.2); }
        .tab-btn { color: rgba(255,255,255,.55); font-size: .88rem; font-weight: 500; background: none; border: none; padding: 10px 20px 12px; cursor: pointer; font-family: 'Poppins', sans-serif; position: relative; transition: .2s; }
        .tab-btn.active { color: white; font-weight: 700; }
        .tab-btn.active::after { content: ''; position: absolute; bottom: -2px; left: 0; right: 0; height: 3px; background: white; border-radius: 2px; }

        /* Riwayat */
        .riwayat-list { margin-top: 16px; }
        .riwayat-card { background: white; border-radius: 14px; padding: 14px 18px; margin-bottom: 10px; display: flex; gap: 14px; align-items: flex-start; box-shadow: 0 2px 10px rgba(0,0,0,.07); transition: .2s; }
        .riwayat-card:hover { box-shadow: 0 5px 16px rgba(0,0,0,.12); }
        .buku-thumb { width: 52px; height: 72px; border-radius: 8px; flex-shrink: 0; overflow: hidden; background: #e8f0fb; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .buku-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .riwayat-info { flex: 1; min-width: 0; }
        .riwayat-actions { margin-left: auto; display: flex; flex-direction: column; align-items: flex-end; gap: 7px; min-width: 150px; }
        .riwayat-actions-row { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px; }
        .riwayat-judul { font-weight: 700; font-size: .88rem; color: #1e293b; margin-bottom: 1px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .riwayat-penulis { font-size: .72rem; color: #94a3b8; margin-bottom: 6px; }
        .tgl-wrap { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 7px; }
        .tgl-item { font-size: .72rem; color: #6b7280; }
        .tgl-item span { color: #1e293b; font-weight: 600; }
        .badge-s { display: inline-flex; align-items: center; gap: 3px; padding: 2px 9px; border-radius: 20px; font-size: .68rem; font-weight: 600; }
        .b-menunggu { background: #fef9c3; color: #854d0e; }
        .b-aktif { background: #dbeafe; color: #1565c0; }
        .b-selesai { background: #dcfce7; color: #166534; }
        .b-terlambat { background: #fee2e2; color: #991b1b; }
        .b-ditolak { background: #fee2e2; color: #991b1b; }
        .b-ulasan { background: #f0fdf4; color: #16a34a; }
        .btn-aksi { font-size: .72rem; padding: 3px 10px; border-radius: 8px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 3px; border: none; cursor: pointer; font-family: 'Poppins', sans-serif; transition: .2s; }
        .btn-cetak { background: #e3f2fd; color: #1565c0; }
        .btn-cetak:hover { background: #1565c0; color: white; }
        .btn-kembali { background: #dcfce7; color: #166534; }
        .btn-kembali:hover { background: #16a34a; color: white; }
        .btn-ulasan-btn { background: #fff7ed; color: #c2410c; }
        .btn-ulasan-btn:hover { background: #ea580c; color: white; }
        .empty-riwayat { background: rgba(255,255,255,.08); border: 1px dashed rgba(255,255,255,.3); border-radius: 14px; padding: 48px; text-align: center; color: white; margin-top: 8px; }
        .empty-riwayat img { width: 100px; margin-bottom: 14px; filter: brightness(0) invert(1); opacity: .6; }
        .empty-riwayat p { font-size: .85rem; opacity: .75; margin-bottom: 16px; }
        .btn-ke-koleksi { background: white; color: #3b6fa5; border-radius: 30px; padding: 9px 24px; font-weight: 600; text-decoration: none; display: inline-block; font-size: .82rem; transition: .2s; }
        .btn-ke-koleksi:hover { background: #f0f7ff; }
        .return-alert { background:#fff7ed; color:#9a3412; border:1px solid #fed7aa; border-radius:14px; padding:12px 16px; margin-bottom:18px; font-size:.84rem; font-weight:600; }

        @keyframes popIn { from { transform: scale(.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body>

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
        <svg width="14" height="14" viewBox="0 0 20 20" fill="#94a3b8"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
        <input type="text" id="searchInput" placeholder="Cari buku...">
    </div>
    <div class="navbar-auth">
        <a href="{{ route('profile') }}" class="user-badge">
            <div class="user-avatar">
                @if($user->foto_url)
                    <img src="{{ $user->foto_url }}" alt="Foto profile">
                @else
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                @endif
            </div>
            {{ $user->nama }}
        </a>
        <button type="button" onclick="document.getElementById('modalLogout').style.display='flex'" class="btn-logout-sm">Logout</button>
    </div>
</nav>

<div id="modalLogout" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; width:100%; max-width:320px; padding:28px 24px; text-align:center; margin:0 16px; animation:popIn .2s ease;">
        <p style="font-size:15px; font-weight:600; color:#1e293b; margin:0 0 8px;">Keluar dari akun?</p>
        <p style="font-size:13px; color:#94a3b8; margin:0 0 24px;">Kamu akan keluar dari akun <strong style="color:#1e293b;">{{ $user->nama }}</strong>.</p>
        <div style="display:flex; gap:10px;">
            <button onclick="document.getElementById('modalLogout').style.display='none'" style="flex:1; padding:9px; border-radius:8px; border:1.5px solid #e2e8f0; background:white; color:#475569; font-size:13px; font-weight:600; font-family:'Poppins',sans-serif; cursor:pointer;">Batal</button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1; margin:0;">
                @csrf
                <button type="submit" style="width:100%; padding:9px; border-radius:8px; border:none; background:#ef4444; color:white; font-size:13px; font-weight:600; cursor:pointer;">Ya, Keluar</button>
            </form>
        </div>
    </div>
</div>

<div class="main-content">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert" style="font-size:.85rem;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert" style="font-size:.85rem;">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(isset($peringatanKembali) && $peringatanKembali->isNotEmpty())
        <div class="return-alert">
            Waktunya pengembalian: {{ $peringatanKembali->pluck('buku.judul')->filter()->take(3)->join(', ') }}.
            Ajukan pengembalian jika buku sudah selesai dibaca.
        </div>
    @endif

    {{-- Profile Card --}}
    <div class="profile-card">
        <div class="profile-avatar">
                @if($user->foto_url)
                    <img src="{{ $user->foto_url }}" alt="Foto profile">
            @else
                {{ strtoupper(substr($user->nama, 0, 1)) }}
                @endif
        </div>
        <div class="profile-info">
            <div class="profile-top">
                <div>
                    <div class="profile-name">{{ $user->nama }}</div>
                    <div class="profile-username">{{ $user->username }}</div>
                </div>
                <button type="button" class="btn-edit-profile" onclick="document.getElementById('editProfileForm').classList.toggle('active')">Edit Profile</button>
            </div>
            <div class="info-grid">
                <div class="info-row">
                    <i class="bi bi-envelope-fill"></i>
                    <span class="lbl">Email</span>
                    <span class="val">{{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span class="lbl">Alamat</span>
                    <span class="val">{{ $user->kecamatan }}</span>
                </div>
                <div class="info-row">
                    <i class="bi bi-calendar3"></i>
                    <span class="lbl">Bergabung</span>
                    <span class="val">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <i class="bi bi-book-fill"></i>
                    <span class="lbl">Total Pinjam</span>
                    <span class="val">{{ $totalPinjam }} buku</span>
                </div>
            </div>
        </div>
    </div>

    <form id="editProfileForm" class="edit-profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="edit-grid">
            <div class="edit-field"><label>Nama</label><input name="nama" value="{{ old('nama', $user->nama) }}" required></div>
            <div class="edit-field"><label>Username</label><input name="username" value="{{ old('username', $user->username) }}" required></div>
            <div class="edit-field"><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
            <div class="edit-field"><label>Alamat</label><select name="kecamatan" required>
                <option value="">-- Pilih Alamat --</option>
                @foreach($alamatBogor as $alamat)
                    <option value="{{ $alamat }}" {{ old('kecamatan', $user->kecamatan) === $alamat ? 'selected' : '' }}>{{ $alamat }}</option>
                @endforeach
            </select></div>
            <div class="edit-field"><label>Password Baru</label><input type="password" name="password" placeholder="Kosongkan jika tidak diganti"></div>
            <div class="edit-field"><label>Foto Profile</label><input type="file" name="foto" accept="image/*"></div>
        </div>
        <button class="btn-save-profile" type="submit">Simpan Profile</button>
    </form>
    @if($user->foto)
        <form method="POST" action="{{ route('profile.foto.destroy') }}" style="margin-top:-12px;margin-bottom:24px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-save-profile" style="background:#ef4444;" onclick="return confirm('Hapus foto profile?')">Hapus Foto Profile</button>
        </form>
    @endif

    {{-- Koleksi Pribadi --}}
    <div class="section-header">
        <div class="section-title">
            <i class="bi bi-bookmark-star-fill" style="color:#fbbf24;"></i> Koleksi Pribadi
        </div>
        <a href="{{ route('dashboard') }}" class="btn-tambah">
            <i class="bi bi-plus-lg"></i> Tambah Koleksi
        </a>
    </div>

    <div class="koleksi-wrap">
        @if($favorit->isEmpty())
        <div class="koleksi-empty">
            <img src="https://cdn-icons-png.flaticon.com/512/3342/3342137.png" alt="">
            <p>Belum ada buku di koleksi pribadi.</p>
            <a href="{{ route('dashboard') }}" class="btn-tambah-koleksi">Jelajahi Buku</a>
        </div>
        @else
        <div class="koleksi-grid">
            @foreach($favorit as $item)
            @if($item->buku)
            <div style="position:relative;">
    <div class="fav-card">
        <div class="fav-thumb">
            <img src="{{ $item->buku->cover_url }}"
                 onerror="this.src='https://via.placeholder.com/52x72?text=📚'"
                 alt="{{ $item->buku->judul }}">
        </div>
        <div class="fav-card-body">
            <div>
                <div class="fav-card-title">{{ $item->buku->judul }}</div>
                <div class="fav-card-author">{{ $item->buku->penulis }}</div>
            </div>
            <div style="display:flex; gap:6px; align-items:center;">
                <a href="{{ route('detailbuku', $item->buku->slug) }}" class="btn-detail-fav" style="flex:1;">Detail</a>
                <form action="{{ route('favorit.hapus', $item->id) }}" method="POST" style="margin:0;">
                    @csrf @method('DELETE')
                    <button type="submit" style="width:26px;height:26px;border-radius:50%;background:#fee2e2;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#ef4444;font-size:.75rem;transition:.2s;" onmouseover="this.style.background='#fca5a5'" onmouseout="this.style.background='#fee2e2'">
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
            @endif
            @endforeach
        </div>
        @endif
    </div>

    {{-- Tabs --}}
    <div class="tabs-wrap">
        <button class="tab-btn active" onclick="switchTab(this, 'peminjaman')">Riwayat Peminjaman</button>
        <button class="tab-btn" onclick="switchTab(this, 'pengembalian')">Riwayat Pengembalian</button>
    </div>

    {{-- Tab Peminjaman --}}
    <div id="tab-peminjaman" class="riwayat-list">
        @forelse($peminjaman as $p)
        <div class="riwayat-card">
            <div class="buku-thumb">
                @if($p->buku && $p->buku->img)
                    <img src="{{ $p->buku->cover_url }}" alt="">
                @else 📚 @endif
            </div>
            <div class="riwayat-info">
                <div class="riwayat-judul">{{ $p->buku->judul ?? '-' }}</div>
                <div class="riwayat-penulis">{{ $p->buku->penulis ?? '' }}</div>
                <div class="tgl-wrap">
                    <div class="tgl-item">Tgl Pinjam: <span>{{ $p->tanggal_pinjam->format('d M Y') }}</span></div>
                    <div class="tgl-item">Batas Kembali: <span>{{ $p->tanggal_kembali->format('d M Y') }}</span></div>
                    @if($p->disetujuiOleh || $p->disetujuiPetugas)
                    <div class="tgl-item">Disetujui oleh: <span>{{ $p->disetujuiOleh->name ?? $p->disetujuiPetugas->name }}</span></div>
                    @endif
                </div>
            </div>
            <div class="riwayat-actions">
                <div class="riwayat-actions-row">
                    @if(isset($p->status_persetujuan))
                        @if($p->status_persetujuan === 'menunggu')
                            <span class="badge-s b-menunggu">&#9203; Menunggu Persetujuan</span>
                        @elseif($p->status_persetujuan === 'ditolak')
                            <span class="badge-s b-ditolak">&#10007; Ditolak</span>
                        @elseif($p->status_persetujuan === 'disetujui')
                            @if($p->status === 'terlambat')
                                <span class="badge-s b-terlambat">&#9888; Terlambat {{ $p->hariTerlambat() }} hari</span>
                            @elseif($p->status === 'selesai')
                                <span class="badge-s b-selesai">&#10003; Selesai</span>
                            @else
                                <span class="badge-s b-aktif">&#10003; Disetujui &middot; Aktif</span>
                            @endif
                        @endif
                    @else
                        <span class="badge-s b-aktif">{{ ucfirst($p->status) }}</span>
                    @endif
                    <a href="{{ route('profile.cetak-bukti', $p->id) }}" class="btn-aksi btn-cetak" target="_blank">
                        <i class="bi bi-printer"></i> Cetak Bukti
                    </a>
                    @if($p->status_persetujuan === 'disetujui' && in_array($p->status, ['aktif', 'terlambat']) && !str_contains($p->catatan_admin ?? '', 'User mengajukan pengembalian'))
                        <form method="POST" action="{{ route('profile.ajukan-pengembalian', $p) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-aksi btn-kembali" onclick="return confirm('Ajukan pengembalian buku ini?')">
                                Ajukan Pengembalian
                            </button>
                        </form>
                    @elseif(str_contains($p->catatan_admin ?? '', 'User mengajukan pengembalian'))
                        <span class="badge-s b-menunggu">Pengembalian Diajukan</span>
                    @endif
                    @if($p->status === 'selesai')
                        @if(!$p->ulasan)
                            <a href="{{ route('ulasan.create', $p->id) }}" class="btn-aksi btn-ulasan-btn">
                                <i class="bi bi-star"></i> Beri Ulasan
                            </a>
                        @else
                            <span class="badge-s b-ulasan"><i class="bi bi-star-fill"></i> {{ $p->ulasan->rating }}/5</span>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="empty-riwayat">
            <img src="https://cdn-icons-png.flaticon.com/512/3342/3342137.png" alt="">
            <p>Belum ada data peminjaman buku.<br>Silakan pilih buku dari koleksi untuk mulai membaca.</p>
            <a href="{{ route('dashboard') }}" class="btn-ke-koleksi">Lihat Koleksi Buku</a>
        </div>
        @endforelse
    </div>

    {{-- Tab Pengembalian --}}
    <div id="tab-pengembalian" class="riwayat-list" style="display:none;">
        @php $pengembalian = $peminjaman->filter(fn($p) => $p->status === 'selesai'); @endphp
        @forelse($pengembalian as $p)
        <div class="riwayat-card">
            <div class="buku-thumb">
                @if($p->buku && $p->buku->img)
                    <img src="{{ $p->buku->cover_url }}" alt="">
                @else 📚 @endif
            </div>
            <div class="riwayat-info">
                <div class="riwayat-judul">{{ $p->buku->judul ?? '-' }}</div>
                <div class="riwayat-penulis">{{ $p->buku->penulis ?? '' }}</div>
                <div class="tgl-wrap">
                    <div class="tgl-item">Tgl Pinjam: <span>{{ $p->tanggal_pinjam->format('d M Y') }}</span></div>
                    <div class="tgl-item">Tgl Kembali: <span>{{ $p->tanggal_kembali->format('d M Y') }}</span></div>
                    @if($p->tanggal_dikembalikan)
                    <div class="tgl-item">Dikembalikan: <span>{{ $p->tanggal_dikembalikan->format('d M Y') }}</span></div>
                    @endif
                    @if($p->dikembalikanOleh || $p->dikembalikanPetugas)
                    <div class="tgl-item">Diterima oleh: <span>{{ $p->dikembalikanOleh->name ?? $p->dikembalikanPetugas->name }}</span></div>
                    @endif
                </div>
            </div>
            <div class="riwayat-actions">
                <div class="riwayat-actions-row">
                    <span class="badge-s b-selesai">&#10003; Dikembalikan</span>
                    <a href="{{ route('profile.cetak-bukti', $p->id) }}" class="btn-aksi btn-cetak" target="_blank">
                        <i class="bi bi-printer"></i> Cetak Bukti
                    </a>
                    @if(!$p->ulasan)
                        <a href="{{ route('ulasan.create', $p->id) }}" class="btn-aksi btn-ulasan-btn">
                            <i class="bi bi-star"></i> Beri Ulasan
                        </a>
                    @else
                        <span class="badge-s b-ulasan"><i class="bi bi-star-fill"></i> {{ $p->ulasan->rating }}/5</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="empty-riwayat">
            <img src="https://cdn-icons-png.flaticon.com/512/3342/3342137.png" alt="">
            <p>Belum terdapat riwayat pengembalian buku.<br>Silakan lakukan peminjaman dan pengembalian untuk melihat riwayat Anda.</p>
            <a href="{{ route('dashboard') }}" class="btn-ke-koleksi">Lihat Koleksi Buku</a>
        </div>
        @endforelse
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function switchTab(btn, tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-peminjaman').style.display   = tab === 'peminjaman'   ? '' : 'none';
    document.getElementById('tab-pengembalian').style.display = tab === 'pengembalian' ? '' : 'none';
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
