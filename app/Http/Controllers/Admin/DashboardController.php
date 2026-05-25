<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku       = Buku::count();
        $totalKategori   = DB::table('kategori')->count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengguna   = User::count();

        return view('admin.dashboard.index', compact(
            'totalBuku',
            'totalKategori',
            'totalPeminjaman',
            'totalPengguna'
        ));
    }
}