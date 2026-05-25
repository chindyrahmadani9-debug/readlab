<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorit;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    
    public function toggle($id)
    {
        $userId = Auth::id();

        $favorit = Favorit::where('user_id', $userId)
                          ->where('buku_id', $id)
                          ->first();

        if ($favorit) {
            $favorit->delete();
            return response()->json(['status' => 'removed', 'message' => 'Dihapus dari koleksi']);
        }

        Favorit::create([
            'user_id' => $userId,
            'buku_id' => $id,
        ]);

        return response()->json(['status' => 'added', 'message' => 'Ditambahkan ke koleksi']);
    }


    public function hapus($id)
    {
        $favorit = Favorit::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();

        $favorit->delete();

        return redirect()->route('profile')
            ->with('success', 'Buku berhasil dihapus dari koleksi pribadi.');
    }
}