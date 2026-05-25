<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function create($peminjaman_id)
    {
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->findOrFail($peminjaman_id);

        if ($peminjaman->ulasan) {
            return redirect()->route('profile')
                ->with('info', 'Kamu sudah memberikan ulasan untuk buku ini.');
        }

        return view('ulasan-form', compact('peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'rating'        => 'required|integer|min:1|max:5',
            'isi_ulasan'    => 'required|string|min:10|max:1000',
        ], [
            'rating.required'     => 'Penilaian wajib dipilih.',
            'isi_ulasan.required' => 'Ulasan wajib diisi.',
            'isi_ulasan.min'      => 'Ulasan minimal 10 karakter.',
        ]);

        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->findOrFail($request->peminjaman_id);

        if ($peminjaman->ulasan) {
            return redirect()->route('profile')
                ->with('info', 'Kamu sudah memberikan ulasan untuk buku ini.');
        }

        Ulasan::create([
            'user_id'       => Auth::id(),
            'buku_id'       => $peminjaman->buku_id,
            'peminjaman_id' => $peminjaman->id,
            'rating'        => $request->rating,
            'isi_ulasan'    => $request->isi_ulasan,
        ]);

        return redirect()->route('profile')
            ->with('success', 'Ulasan berhasil dikirim!');
    }
}