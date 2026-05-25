<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function create($slug)
    {
        $buku = Buku::where('slug', $slug)->firstOrFail();

        if ($buku->stok <= 0) {
            return redirect()->route('detailbuku', $buku->slug)
                ->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        $sudahPinjam = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['aktif', 'terlambat'])
            ->where('status_persetujuan', 'disetujui')
            ->exists();

        if ($sudahPinjam) {
            return redirect()->route('detailbuku', $buku->slug)
                ->with('error', 'Kamu sudah meminjam buku ini dan belum mengembalikannya.');
        }

        $menunggu = Peminjaman::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->where('status_persetujuan', 'menunggu')
            ->exists();

        if ($menunggu) {
            return redirect()->route('detailbuku', $buku->slug)
                ->with('error', 'Pengajuan peminjaman buku ini sedang menunggu persetujuan petugas.');
        }

        return view('peminjaman', compact('buku'));
    }

    public function store(Request $request)
{
    $request->validate([
        'buku_id'         => 'required|exists:buku,id',
        'tanggal_pinjam'  => 'required|date|after_or_equal:today',
        'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
    ], [
        'tanggal_pinjam.required'       => 'Tanggal pinjam wajib diisi.',
        'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
        'tanggal_kembali.required'      => 'Tanggal pengembalian wajib diisi.',
        'tanggal_kembali.after'         => 'Tanggal pengembalian harus setelah tanggal pinjam.',
    ]);

    $buku = Buku::findOrFail($request->buku_id);

    Peminjaman::create([
        'user_id'            => Auth::id(),
        'buku_id'            => $buku->id,
        'tanggal_pinjam'     => $request->tanggal_pinjam,
        'tanggal_kembali'    => $request->tanggal_kembali,
        'status'             => 'aktif',
        'status_persetujuan' => 'menunggu',
    ]);

    return redirect()->route('peminjaman', $buku->slug)
        ->with('popup_sukses', '1')
        ->with('tgl_pinjam', \Carbon\Carbon::parse($request->tanggal_pinjam)->format('d M Y'))
        ->with('tgl_kembali', \Carbon\Carbon::parse($request->tanggal_kembali)->format('d M Y'));
}

    public function riwayat()
    {
        $peminjaman = Peminjaman::with(['buku', 'ulasan', 'disetujuiOleh', 'disetujuiPetugas', 'dikembalikanOleh', 'dikembalikanPetugas'])
            ->where('user_id', Auth::id())
            ->latest('tanggal_pinjam')
            ->get()
            ->map(function ($item) {
                if (
                    $item->status === 'aktif'
                    && $item->status_persetujuan === 'disetujui'
                    && Carbon::parse($item->tanggal_kembali)->isPast()
                ) {
                    $item->update(['status' => 'terlambat']);
                    $item->status = 'terlambat';
                }
                return $item;
            });

        return view('riwayat-pinjam', compact('peminjaman'));
    }
}
