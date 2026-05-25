<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Daftar alamat valid wilayah Bogor
    private array $kecamatanBogor = [
        'Bogor Barat',
        'Bogor Selatan',
        'Bogor Tengah',
        'Bogor Timur',
        'Bogor Utara',
        'Tanah Sareal',
        'Babakan Madang',
        'Bojong Gede',
        'Caringin',
        'Cariu',
        'Ciampea',
        'Ciawi',
        'Cibinong',
        'Cibungbulang',
        'Cigombong',
        'Cigudeg',
        'Cijeruk',
        'Cileungsi',
        'Ciomas',
        'Cisarua',
        'Citeureup',
        'Dramaga',
        'Gunung Putri',
        'Gunung Sindur',
        'Jasinga',
        'Jonggol',
        'Kemang',
        'Klapanunggal',
        'Leuwiliang',
        'Leuwisadeng',
        'Megamendung',
        'Nanggung',
        'Pamijahan',
        'Parung',
        'Parung Panjang',
        'Rancabungur',
        'Rumpin',
        'Sukajaya',
        'Sukamakmur',
        'Sukaraja',
        'Tajurhalang',
        'Tamansari',
        'Tanjungsari',
        'Tenjo',
        'Tenjolaya',
    ];

    public function show()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        // Validasi semua field
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'kecamatan' => 'required|in:' . implode(',', $this->kecamatanBogor),
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan, pilih yang lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'kecamatan.required' => 'Alamat wajib dipilih.',
            'kecamatan.in' => 'Pilih alamat yang ada di wilayah Bogor.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password_confirmation.required' => 'Konfirmasi kata sandi wajib diisi.',
        ]);

        // Simpan ke database
        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'kecamatan' => $request->kecamatan,
            'password' => Hash::make($request->password),
        ]);

        // Login otomatis setelah register
        Auth::login($user);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->nama . '!');
    }
}
