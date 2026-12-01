<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha')->nullable();
            $table->string('nama_pemilik')->nullable();
            $table->text('alamat')->nullable();
            $table->string('logo')->nullable();
            $table->string('ikon')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            'nama_usaha' => 'Bengkel Pintar',
            'nama_pemilik' => '-',
            'alamat' => '-',
            'logo' => null,
            'ikon' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
