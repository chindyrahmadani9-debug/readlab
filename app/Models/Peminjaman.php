<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'status',
        'status_persetujuan',
        'disetujui_oleh',
        'disetujui_petugas_id',
        'dikembalikan_oleh',
        'dikembalikan_petugas_id',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_pinjam'       => 'date',
        'tanggal_kembali'      => 'date',
        'tanggal_dikembalikan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }

    public function disetujuiOleh()
    {
        return $this->belongsTo(Admin::class, 'disetujui_oleh');
    }

    public function dikembalikanOleh()
    {
        return $this->belongsTo(Admin::class, 'dikembalikan_oleh');
    }

    public function disetujuiPetugas()
    {
        return $this->belongsTo(Petugas::class, 'disetujui_petugas_id');
    }

    public function dikembalikanPetugas()
    {
        return $this->belongsTo(Petugas::class, 'dikembalikan_petugas_id');
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'aktif' && now()->isAfter($this->tanggal_kembali);
    }

    public function hariTerlambat(): int
    {
        if (!$this->isTerlambat()) return 0;
        return (int) now()->diffInDays($this->tanggal_kembali);
    }
}
