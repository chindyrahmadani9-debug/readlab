<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('penulis');
            $table->string('penerbit')->nullable();
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->foreign('kategori_id')->references('id')->on('kategori')->nullOnDelete();
            $table->year('tahun')->nullable();
            $table->integer('halaman')->nullable();
            $table->string('isbn')->nullable();
            $table->string('genre');
            $table->text('sinopsis')->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->string('img')->nullable();
            $table->string('warna')->nullable();
            $table->string('kode')->nullable();
            $table->integer('stok')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};