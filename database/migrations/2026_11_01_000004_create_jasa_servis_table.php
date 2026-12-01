<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jasa_servis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jasa', 50)->unique();
            $table->string('nama_jasa');
            $table->decimal('harga', 15, 2)->default(0);
            $table->integer('estimasi_menit')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jasa_servis');
    }
};
