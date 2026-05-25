<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    protected $table = 'favorit';
    protected $fillable = ['user_id', 'buku_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ RELASI INI YANG KURANG — tanpa ini $item->buku selalu null
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}