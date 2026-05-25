<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Favorit;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BukuController extends Controller
{
    public function index()
    {
        $buku     = Buku::with('kategori')->get();
        $kategori = Kategori::all();

        $favoritIds = [];
        if (Auth::check()) {
            $favoritIds = Favorit::where('user_id', Auth::id())
                ->pluck('buku_id')
                ->toArray();
        }

        $peringatanKembali = collect();
        if (Auth::check()) {
            $peringatanKembali = Peminjaman::with('buku')
                ->where('user_id', Auth::id())
                ->where('status_persetujuan', 'disetujui')
                ->whereIn('status', ['aktif', 'terlambat'])
                ->whereDate('tanggal_kembali', '<=', Carbon::today())
                ->latest('tanggal_kembali')
                ->get();
        }

        $view = Auth::check() ? 'dashboard' : 'landing';

        return view($view, compact('buku', 'favoritIds', 'kategori', 'peringatanKembali'));
    }

    public function detail($slug)
    {
        $buku = Buku::with('kategori')->where('slug', $slug)->firstOrFail();

        $favoritIds = [];
        if (Auth::check()) {
            $favoritIds = Favorit::where('user_id', Auth::id())
                ->pluck('buku_id')
                ->toArray();
        }

        return view('detailbuku', compact('buku', 'favoritIds'));
    }
}
