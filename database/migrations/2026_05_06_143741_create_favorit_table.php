<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('favorit', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke ID user yang sedang login
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        // Menghubungkan ke ID buku (pastikan tipe datanya sama dengan ID di tabel buku kamu)
        $table->unsignedBigInteger('buku_id'); 
        
        $table->timestamps();

        // Mencegah duplikasi: Satu user tidak bisa menyukai buku yang sama dua kali
        $table->unique(['user_id', 'buku_id']);
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('favorit');
    }
};
