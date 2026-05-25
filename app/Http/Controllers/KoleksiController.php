<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorit;
use App\Models\Buku; // Import model Buku kamu

class KoleksiController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        
        // Ambil ID buku yang difavoritkan
        $favoritIds = Favorit::where('user_id', $userId)->pluck('buku_id')->toArray();
        
        // Ambil data detail bukunya dari tabel buku
        $koleksiBuku = Buku::whereIn('id', $favoritIds)->get();
        
        return view('koleksi_pribadi', compact('koleksiBuku'));
    }
}