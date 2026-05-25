<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // ← ini yang kurang

class KategoriSeeder extends Seeder
{
    public function run()
    {
        DB::table('kategori')->insert([
            ['id' => 1, 'nama' => 'Novel',   'slug' => 'novel',   'deskripsi' => 'Karya fiksi panjang berbentuk prosa.', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama' => 'Sejarah', 'slug' => 'sejarah', 'deskripsi' => 'Buku bertema sejarah dan peradaban.',  'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama' => 'Komik',   'slug' => 'komik',   'deskripsi' => 'Buku bergambar dan cerita komik.',     'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}