<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admins') || !Schema::hasTable('petugas') || !Schema::hasColumn('admins', 'role')) {
            return;
        }

        DB::table('admins')
            ->where('role', 'petugas')
            ->orderBy('id')
            ->get()
            ->each(function ($adminPetugas) {
                $petugas = DB::table('petugas')->where('email', $adminPetugas->email)->first();

                if (!$petugas) {
                    $petugasId = DB::table('petugas')->insertGetId([
                        'name' => $adminPetugas->name,
                        'email' => $adminPetugas->email,
                        'password' => $adminPetugas->password,
                        'foto' => $adminPetugas->foto,
                        'created_at' => $adminPetugas->created_at,
                        'updated_at' => $adminPetugas->updated_at,
                    ]);
                } else {
                    $petugasId = $petugas->id;
                }

                DB::table('peminjaman')
                    ->where('disetujui_oleh', $adminPetugas->id)
                    ->update([
                        'disetujui_petugas_id' => $petugasId,
                        'disetujui_oleh' => null,
                    ]);

                DB::table('peminjaman')
                    ->where('dikembalikan_oleh', $adminPetugas->id)
                    ->update([
                        'dikembalikan_petugas_id' => $petugasId,
                        'dikembalikan_oleh' => null,
                    ]);

                DB::table('admins')->where('id', $adminPetugas->id)->delete();
            });
    }

    public function down(): void
    {
        // Data petugas sengaja tetap berada di tabel petugas agar akun tidak hilang saat rollback parsial.
    }
};
