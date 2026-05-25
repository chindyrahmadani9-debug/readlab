<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use App\Models\Peminjaman;


class User extends Authenticatable

{
    use Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'kecamatan',
        'password',
        'role',
        'status',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    
public function koleksi()
{
    return $this->hasMany(Koleksi::class);
}

public function peminjaman()
{
    return $this->hasMany(Peminjaman::class);
}

public function getFotoUrlAttribute(): ?string
{
    if (!$this->foto) {
        return null;
    }

    if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
        return $this->foto;
    }

    if (Storage::disk('public')->exists($this->foto)) {
        return asset('storage/' . ltrim($this->foto, '/'));
    }

    return asset('img/' . ltrim($this->foto, '/'));
}
}
