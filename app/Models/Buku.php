<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'judul',
        'slug',
        'penulis',
        'penerbit',
        'tahun',
        'halaman',
        'isbn',
        'genre',
        'kategori_id',
        'sinopsis',
        'rating',
        'img',
        'warna',
        'kode',
        'stok',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function getCoverUrlAttribute(): string
    {
        if (!$this->img) {
            return 'https://via.placeholder.com/200x280?text=Buku';
        }

        if (str_starts_with($this->img, 'http://') || str_starts_with($this->img, 'https://')) {
            return $this->img;
        }

        if (Storage::disk('public')->exists($this->img)) {
            return asset('storage/' . ltrim($this->img, '/'));
        }

        return asset('img/' . ltrim($this->img, '/'));
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class);
    }
}
