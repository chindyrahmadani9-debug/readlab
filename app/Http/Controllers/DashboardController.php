<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Favorit;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userFavoritIds = [];
        if (Auth::check()) {
            $userFavoritIds = Favorit::where('user_id', Auth::id())
                                     ->pluck('buku_id')
                                     ->toArray();
        }

        $buku      = Buku::with('kategori')->get();
        $kategori  = Kategori::all();

        return view('dashboard', compact('buku', 'userFavoritIds', 'kategori'));
    }
}