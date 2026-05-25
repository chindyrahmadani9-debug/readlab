<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'disetujui_petugas_id')) {
                $table->foreignId('disetujui_petugas_id')->nullable()->after('disetujui_oleh')->constrained('petugas')->nullOnDelete();
            }

            if (!Schema::hasColumn('peminjaman', 'dikembalikan_petugas_id')) {
                $table->foreignId('dikembalikan_petugas_id')->nullable()->after('dikembalikan_oleh')->constrained('petugas')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman', 'disetujui_petugas_id')) {
                $table->dropConstrainedForeignId('disetujui_petugas_id');
            }

            if (Schema::hasColumn('peminjaman', 'dikembalikan_petugas_id')) {
                $table->dropConstrainedForeignId('dikembalikan_petugas_id');
            }
        });
    }
};
