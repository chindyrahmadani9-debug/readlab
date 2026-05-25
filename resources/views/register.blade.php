<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ReadLab – Registrasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Poppins', sans-serif;
    background: #3b6fa5;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.auth-card {
    display: flex;
    width: 820px;
    max-width: 100%;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.3);
    animation: fadeUp .4s cubic-bezier(.22,1,.36,1) both;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Panel kiri */
.brand-panel {
    width: 250px;
    flex-shrink: 0;
    background: #2d5a8a;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    gap: 14px;
}

.brand-logo img {
    width: 200px;
}

.brand-name {
    font-size: 1.8rem;
    font-weight: 1000;
    color: white;
    letter-spacing: -.5px;
}

.brand-name span { color: #93C5FD; }


/* Panel kanan */
.form-panel {
    flex: 1;
    background: white;
    padding: 36px 36px 32px;
    overflow-y: auto;
    max-height: 95vh;
}

.form-panel::-webkit-scrollbar { width: 3px; }
.form-panel::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

.form-panel h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.subtitle {
    font-size: .83rem;
    color: #94a3b8;
    margin-bottom: 28px;
}

/* Notice */
.notice {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 10px;
    padding: 9px 13px;
    font-size: .78rem;
    color: #1d4ed8;
    font-weight: 500;
    margin-bottom: 18px;
}

/* Alert */
.alert {
    border-radius: 10px;
    padding: 10px 14px;
    font-size: .82rem;
    font-weight: 500;
    margin-bottom: 16px;
}
.alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

/* Field */
.field { margin-bottom: 14px; }

.field label {
    display: block;
    font-size: .72rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 5px;
}

.field input,
.field select {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: .875rem;
    font-family: 'Poppins', sans-serif;
    color: #1e293b;
    background: #f8fafc;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    appearance: none;
}

.field input:focus,
.field select:focus {
    border-color: #3b6fa5;
    box-shadow: 0 0 0 3px rgba(59,111,165,.13);
    background: white;
}

.field input.is-invalid,
.field select.is-invalid {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239,68,68,.1) !important;
}

/* Custom select arrow */
.select-wrap { position: relative; }

.select-wrap::after {
    content: '▾';
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 13px;
    pointer-events: none;
}

.select-wrap select { padding-right: 36px; cursor: pointer; }

.err {
    font-size: .72rem;
    color: #ef4444;
    margin-top: 4px;
}

/* Grid 2 kolom - hanya untuk nama+username dan password */
.row2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 14px;
}

/* Tombol */
.btn-submit {
    width: 100%;
    padding: 11px;
    background: #3b6fa5;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: .93rem;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    cursor: pointer;
    margin-top: 4px;
    transition: background .2s, transform .15s;
}

.btn-submit:hover  { background: #2d5a8a; transform: translateY(-1px); }
.btn-submit:active { transform: translateY(0); }

/* Divider */
.divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 16px 0;
    font-size: .78rem;
    color: #cbd5e1;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

/* Link */
.link-row {
    text-align: center;
    font-size: .83rem;
    color: #94a3b8;
}

.link-row a {
    color: #3b6fa5;
    font-weight: 600;
    text-decoration: none;
}

.link-row a:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="auth-card">

    {{-- Panel kiri --}}
    <div class="brand-panel">
        <div class="brand-logo">
            <img src="{{ asset('img/readlab2.png') }}" alt="ReadLab">
        </div>
        <div class="brand-name">Read<span>Lab</span></div>
    </div>

    {{-- Panel kanan --}}
    <div class="form-panel">
        <h2>Registrasi</h2>
        <p class="subtitle">Buat akun ReadLab Anda sekarang</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <div class="notice">
            <svg width="13" height="13" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
            </svg>
            Layanan hanya tersedia untuk alamat di wilayah <strong>Bogor</strong>
        </div>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            {{-- Nama + Username (2 kolom) --}}
            <div class="row2">
                <div class="field" style="margin-bottom:0">
                    <label>Nama Lengkap</label>
                    <input type="text"
                           name="nama"
                           value="{{ old('nama') }}"
                           placeholder="Nama lengkap"
                           class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
                           autofocus>
                    @error('nama') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="field" style="margin-bottom:0">
                    <label>Username</label>
                    <input type="text"
                           name="username"
                           value="{{ old('username') }}"
                           placeholder="Username"
                           class="{{ $errors->has('username') ? 'is-invalid' : '' }}">
                    @error('username') <div class="err">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Email (full width, berdiri sendiri) --}}
            <div class="field">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="email@contoh.com"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Alamat dropdown (full width) --}}
            <div class="field">
                <label>Alamat <span style="color:#ef4444">*</span></label>
                <div class="select-wrap">
                    <select name="kecamatan" class="{{ $errors->has('kecamatan') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Alamat --</option>

                        <optgroup label="── Kota Bogor ──">
                            <option value="Bogor Barat"   {{ old('kecamatan') == 'Bogor Barat'   ? 'selected' : '' }}>Bogor Barat</option>
                            <option value="Bogor Selatan" {{ old('kecamatan') == 'Bogor Selatan' ? 'selected' : '' }}>Bogor Selatan</option>
                            <option value="Bogor Tengah"  {{ old('kecamatan') == 'Bogor Tengah'  ? 'selected' : '' }}>Bogor Tengah</option>
                            <option value="Bogor Timur"   {{ old('kecamatan') == 'Bogor Timur'   ? 'selected' : '' }}>Bogor Timur</option>
                            <option value="Bogor Utara"   {{ old('kecamatan') == 'Bogor Utara'   ? 'selected' : '' }}>Bogor Utara</option>
                            <option value="Tanah Sareal"  {{ old('kecamatan') == 'Tanah Sareal'  ? 'selected' : '' }}>Tanah Sareal</option>
                        </optgroup>

                        <optgroup label="── Kabupaten Bogor ──">
                            <option value="Babakan Madang"  {{ old('kecamatan') == 'Babakan Madang'  ? 'selected' : '' }}>Babakan Madang</option>
                            <option value="Bojong Gede"     {{ old('kecamatan') == 'Bojong Gede'     ? 'selected' : '' }}>Bojong Gede</option>
                            <option value="Caringin"        {{ old('kecamatan') == 'Caringin'        ? 'selected' : '' }}>Caringin</option>
                            <option value="Cariu"           {{ old('kecamatan') == 'Cariu'           ? 'selected' : '' }}>Cariu</option>
                            <option value="Ciampea"         {{ old('kecamatan') == 'Ciampea'         ? 'selected' : '' }}>Ciampea</option>
                            <option value="Ciawi"           {{ old('kecamatan') == 'Ciawi'           ? 'selected' : '' }}>Ciawi</option>
                            <option value="Cibinong"        {{ old('kecamatan') == 'Cibinong'        ? 'selected' : '' }}>Cibinong</option>
                            <option value="Cibungbulang"    {{ old('kecamatan') == 'Cibungbulang'    ? 'selected' : '' }}>Cibungbulang</option>
                            <option value="Cigombong"       {{ old('kecamatan') == 'Cigombong'       ? 'selected' : '' }}>Cigombong</option>
                            <option value="Cigudeg"         {{ old('kecamatan') == 'Cigudeg'         ? 'selected' : '' }}>Cigudeg</option>
                            <option value="Cijeruk"         {{ old('kecamatan') == 'Cijeruk'         ? 'selected' : '' }}>Cijeruk</option>
                            <option value="Cileungsi"       {{ old('kecamatan') == 'Cileungsi'       ? 'selected' : '' }}>Cileungsi</option>
                            <option value="Ciomas"          {{ old('kecamatan') == 'Ciomas'          ? 'selected' : '' }}>Ciomas</option>
                            <option value="Cisarua"         {{ old('kecamatan') == 'Cisarua'         ? 'selected' : '' }}>Cisarua</option>
                            <option value="Citeureup"       {{ old('kecamatan') == 'Citeureup'       ? 'selected' : '' }}>Citeureup</option>
                            <option value="Dramaga"         {{ old('kecamatan') == 'Dramaga'         ? 'selected' : '' }}>Dramaga</option>
                            <option value="Gunung Putri"    {{ old('kecamatan') == 'Gunung Putri'    ? 'selected' : '' }}>Gunung Putri</option>
                            <option value="Gunung Sindur"   {{ old('kecamatan') == 'Gunung Sindur'   ? 'selected' : '' }}>Gunung Sindur</option>
                            <option value="Jasinga"         {{ old('kecamatan') == 'Jasinga'         ? 'selected' : '' }}>Jasinga</option>
                            <option value="Jonggol"         {{ old('kecamatan') == 'Jonggol'         ? 'selected' : '' }}>Jonggol</option>
                            <option value="Kemang"          {{ old('kecamatan') == 'Kemang'          ? 'selected' : '' }}>Kemang</option>
                            <option value="Klapanunggal"    {{ old('kecamatan') == 'Klapanunggal'    ? 'selected' : '' }}>Klapanunggal</option>
                            <option value="Leuwiliang"      {{ old('kecamatan') == 'Leuwiliang'      ? 'selected' : '' }}>Leuwiliang</option>
                            <option value="Leuwisadeng"     {{ old('kecamatan') == 'Leuwisadeng'     ? 'selected' : '' }}>Leuwisadeng</option>
                            <option value="Megamendung"     {{ old('kecamatan') == 'Megamendung'     ? 'selected' : '' }}>Megamendung</option>
                            <option value="Nanggung"        {{ old('kecamatan') == 'Nanggung'        ? 'selected' : '' }}>Nanggung</option>
                            <option value="Pamijahan"       {{ old('kecamatan') == 'Pamijahan'       ? 'selected' : '' }}>Pamijahan</option>
                            <option value="Parung"          {{ old('kecamatan') == 'Parung'          ? 'selected' : '' }}>Parung</option>
                            <option value="Parung Panjang"  {{ old('kecamatan') == 'Parung Panjang'  ? 'selected' : '' }}>Parung Panjang</option>
                            <option value="Rancabungur"     {{ old('kecamatan') == 'Rancabungur'     ? 'selected' : '' }}>Rancabungur</option>
                            <option value="Rumpin"          {{ old('kecamatan') == 'Rumpin'          ? 'selected' : '' }}>Rumpin</option>
                            <option value="Sukajaya"        {{ old('kecamatan') == 'Sukajaya'        ? 'selected' : '' }}>Sukajaya</option>
                            <option value="Sukamakmur"      {{ old('kecamatan') == 'Sukamakmur'      ? 'selected' : '' }}>Sukamakmur</option>
                            <option value="Sukaraja"        {{ old('kecamatan') == 'Sukaraja'        ? 'selected' : '' }}>Sukaraja</option>
                            <option value="Tajurhalang"     {{ old('kecamatan') == 'Tajurhalang'     ? 'selected' : '' }}>Tajurhalang</option>
                            <option value="Tamansari"       {{ old('kecamatan') == 'Tamansari'       ? 'selected' : '' }}>Tamansari</option>
                            <option value="Tanjungsari"     {{ old('kecamatan') == 'Tanjungsari'     ? 'selected' : '' }}>Tanjungsari</option>
                            <option value="Tenjo"           {{ old('kecamatan') == 'Tenjo'           ? 'selected' : '' }}>Tenjo</option>
                            <option value="Tenjolaya"       {{ old('kecamatan') == 'Tenjolaya'       ? 'selected' : '' }}>Tenjolaya</option>
                        </optgroup>
                    </select>
                </div>
                @error('kecamatan') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Password + Konfirmasi (2 kolom) --}}
            <div class="row2">
                <div class="field" style="margin-bottom:0">
                    <label>Kata Sandi</label>
                    <input type="password"
                           name="password"
                           placeholder="Min. 6 karakter"
                           class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                    @error('password') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="field" style="margin-bottom:0">
                    <label>Konfirmasi Kata Sandi</label>
                    <input type="password"
                           name="password_confirmation"
                           placeholder="Ulangi kata sandi">
                </div>
            </div>

            <button type="submit" class="btn-submit" style="margin-top:18px">Registrasi</button>
        </form>

        <div class="divider">atau</div>

        <div class="link-row">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
