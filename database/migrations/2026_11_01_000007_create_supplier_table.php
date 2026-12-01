<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id();
            $table->string('nama_supplier');
            $table->string('nama_barang')->nullable();
            $table->integer('stok')->default(0);
            $table->decimal('harga', 15, 2)->default(0);
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->date('tanggal_masuk')->nullable();
            $table->string('kontak_person')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
