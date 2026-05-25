<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign(['disetujui_oleh']);
            $table->foreign('disetujui_oleh')->references('id')->on('admins')->nullOnDelete();

            if (!Schema::hasColumn('peminjaman', 'dikembalikan_oleh')) {
                $table->unsignedBigInteger('dikembalikan_oleh')->nullable()->after('disetujui_oleh');
                $table->foreign('dikembalikan_oleh')->references('id')->on('admins')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign(['disetujui_oleh']);
            $table->foreign('disetujui_oleh')->references('id')->on('users')->nullOnDelete();

            if (Schema::hasColumn('peminjaman', 'dikembalikan_oleh')) {
                $table->dropForeign(['dikembalikan_oleh']);
                $table->dropColumn('dikembalikan_oleh');
            }
        });
    }
};
