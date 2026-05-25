<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Petugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('petugas')->check()) {
            return redirect()->route('petugas.dashboard');
        }

        return view('petugas.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (!Auth::guard('petugas')->attempt($credentials)) {
            $userPetugas = User::where('email', $request->email)
                ->where('role', 'petugas')
                ->first();

            if (!$userPetugas || !Hash::check($request->password, $userPetugas->password)) {
                return back()->withErrors(['login' => 'Data login petugas tidak sesuai.'])->withInput();
            }

            $petugas = Petugas::updateOrCreate(
                ['email' => $userPetugas->email],
                [
                    'name' => $userPetugas->nama ?? $userPetugas->username,
                    'password' => $userPetugas->password,
                    'foto' => $userPetugas->foto,
                ]
            );

            Auth::guard('petugas')->login($petugas);
        }

        $request->session()->regenerate();

        return redirect()->route('petugas.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('petugas')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('petugas.login');
    }
}
