<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('buku_id')->constrained('buku')->cascadeOnDelete();
            $table->foreignId('peminjaman_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->integer('rating')->between(1, 5);
            $table->text('isi_ulasan');
            $table->timestamps();

            // Satu user hanya bisa kasih ulasan sekali per peminjaman
            $table->unique(['user_id', 'peminjaman_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};