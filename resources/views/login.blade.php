<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ReadLab – Login</title>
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

.login-card {
    display: flex;
    width: 750px;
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

.field { margin-bottom: 16px; }

.field label {
    display: block;
    font-size: .75rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 6px;
}

.field input {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: .88rem;
    font-family: 'Poppins', sans-serif;
    color: #1e293b;
    background: #f8fafc;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.field input:focus {
    border-color: #3b6fa5;
    box-shadow: 0 0 0 3px rgba(59,111,165,.13);
    background: white;
}

.field input.is-invalid {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239,68,68,.1);
}

.err {
    font-size: .73rem;
    color: #ef4444;
    margin-top: 4px;
}

.alert {
    border-radius: 10px;
    padding: 10px 14px;
    font-size: .82rem;
    font-weight: 500;
    margin-bottom: 18px;
}

.alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

.btn-login {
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
    margin-top: 6px;
    transition: background .2s, transform .15s;
}

.btn-login:hover  { background: #2d5a8a; transform: translateY(-1px); }
.btn-login:active { transform: translateY(0); }

.divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 18px 0;
    color: #cbd5e1;
    font-size: .78rem;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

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

<div class="login-card">

    {{-- Panel kiri --}}
    <div class="brand-panel">
        <div class="brand-logo">
            <img src="{{ asset('img/readlab2.png') }}" alt="ReadLab">
        </div>
        <div class="brand-name">Read<span>Lab</span></div>
    </div>

    {{-- Panel kanan --}}
    <div class="form-panel">
        <h2>Login</h2>
        <p class="subtitle">Masuk ke akun ReadLab Anda</p>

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

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            {{-- Username --}}
            <div class="field">
                <label>Username</label>
                <input type="text"
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username"
                       class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                       autofocus>
                @error('username')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="field">
                <label>Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="email@contoh.com"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                @error('email')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="field">
                <label>Kata Sandi</label>
                <input type="password"
                       name="password"
                       placeholder="Masukkan kata sandi"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                @error('password')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="divider">atau</div>

        <div class="link-row">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
        <div class="link-row" style="margin-top:10px;">
            Petugas perpustakaan? <a href="{{ route('petugas.login') }}">Login petugas</a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
