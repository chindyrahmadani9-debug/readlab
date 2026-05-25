<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas - ReadLab</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #3b6fa5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 44px 48px;
            width: 420px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.18);
        }
        .login-title {
            font-size: 26px;
            font-weight: 700;
            color: #3b6fa5;
            text-align: center;
            margin-bottom: 20px;
        }
        .logo-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 14px;
        }
        .logo-text {
            font-size: 22px;
            font-weight: 700;
            color: #3b6fa5;
            letter-spacing: 1px;
        }
        .logo-text span { color: #3b6fa5; }
        .subtitle {
            font-size: 13px;
            color: #6b7a99;
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.6;
        }
        .form-group {
            position: relative;
            margin-bottom: 18px;
        }
        .form-group label {
            position: absolute;
            top: -9px;
            left: 12px;
            background: #fff;
            padding: 0 4px;
            font-size: 12px;
            color: #6b7a99;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #c8d2e6;
            border-radius: 8px;
            font-size: 14px;
            color: #1e2a3a;
            outline: none;
            transition: border 0.2s;
            background: #fff;
        }
        .form-group input:focus { border-color: #3b6fa5; }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #3b6fa5;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
            letter-spacing: 0.5px;
        }
        .btn-login:hover { background: #315e8e; }
        .login-link {
            color: #3b6fa5;
            text-decoration: none;
            font-size: 13px;
            display: block;
            text-align: center;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h1 class="login-title">Login Petugas</h1>

        <div class="logo-wrap">
            <div class="logo-text">Read<span>Lab</span></div>
        </div>

        <p class="subtitle">Masuk untuk mengelola peminjaman<br>dan pengembalian buku</p>

        @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('petugas.login.post') }}">
            @csrf
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" autofocus>
            </div>
            <div class="form-group">
                <label>Email Petugas</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>

        <a href="{{ route('login') }}" class="login-link">Login sebagai pengguna</a>
    </div>
</body>
</html>
