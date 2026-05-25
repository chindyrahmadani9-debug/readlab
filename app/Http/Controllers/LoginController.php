<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Cari user berdasarkan username + email
        $user = User::where('username', $request->username)
                    ->where('email', $request->email)
                    ->first();

        // User tidak ditemukan (belum punya akun / data salah)
        if (!$user) {
            return back()->withErrors([
                'username' => 'Akun tidak ditemukan. Silakan daftar terlebih dahulu atau periksa kembali data yang dimasukkan.',
            ])->withInput();
        }

        // Password salah
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Kata sandi yang kamu masukkan salah.',
            ])->withInput();
        }

        // ── Cek status akun ─────────────────────────────────────
        // Jika kolom 'status' ada di tabel users
        if (isset($user->status) && $user->status === 'nonaktif') {
            return back()->withErrors([
                'username' => 'Akun kamu telah dinonaktifkan. Hubungi petugas untuk informasi lebih lanjut.',
            ])->withInput();
        }

        // ── Cek role & arahkan ke halaman yang sesuai ───────────
        $role = $user->role ?? 'user'; // default role: user

        if ($role === 'petugas') {
            $petugas = Petugas::updateOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->nama ?? $user->username,
                    'password' => $user->password,
                    'foto' => $user->foto,
                ]
            );

            Auth::guard('petugas')->login($petugas);
            $request->session()->regenerate();

            return redirect()->route('petugas.dashboard')
                ->with('success', 'Selamat datang, Petugas ' . ($petugas->name ?? $user->nama) . '!');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard')
                            ->with('success', 'Selamat datang, Admin ' . $user->nama . '!'),
            default   => redirect()->route('dashboard')
                            ->with('success', 'Selamat datang kembali, ' . $user->nama . '!'),
        };
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        Auth::guard('petugas')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
