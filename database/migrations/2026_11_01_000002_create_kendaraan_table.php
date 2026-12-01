<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->string('no_polisi', 20);
            $table->string('merk', 100);
            $table->string('model', 100);
            $table->integer('tahun')->nullable();
            $table->string('warna', 50)->nullable();
            $table->string('no_rangka', 100)->nullable();
            $table->string('no_mesin', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
