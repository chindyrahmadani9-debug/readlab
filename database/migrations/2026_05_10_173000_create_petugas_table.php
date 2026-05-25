<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'role')) {
            DB::table('admins')
                ->where('role', 'petugas')
                ->orderBy('id')
                ->get()
                ->each(function ($item) {
                    DB::table('petugas')->updateOrInsert(
                        ['email' => $item->email],
                        [
                            'name' => $item->name,
                            'password' => $item->password,
                            'foto' => $item->foto,
                            'created_at' => $item->created_at,
                            'updated_at' => $item->updated_at,
                        ]
                    );
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};
