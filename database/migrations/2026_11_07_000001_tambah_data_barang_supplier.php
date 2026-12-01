<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('supplier')) {
            // add missing columns for legacy DBs
            Schema::table('supplier', function (Blueprint $table) {
                if (!Schema::hasColumn('supplier', 'nama_barang')) $table->string('nama_barang', 100)->nullable()->after('nama_supplier');
                if (!Schema::hasColumn('supplier', 'stok')) $table->integer('stok')->default(0)->after('nama_barang');
                if (!Schema::hasColumn('supplier', 'harga')) $table->decimal('harga', 15, 2)->default(0)->after('stok');
                if (!Schema::hasColumn('supplier', 'tanggal_masuk')) $table->date('tanggal_masuk')->nullable()->after('harga');
            });
        } else {
            Schema::create('supplier', function (Blueprint $table) {
                $table->id();
                $table->string('nama_supplier');
                $table->string('nama_barang')->nullable();
                $table->integer('stok')->default(0);
                $table->decimal('harga', 15, 2)->default(0);
                $table->date('tanggal_masuk')->nullable();
                $table->string('kontak_person')->nullable();
                $table->string('no_hp', 20)->nullable();
                $table->string('email')->nullable();
                $table->text('alamat')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('stok_barang')) {
            Schema::create('stok_barang', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('supplier_id');
                $table->enum('jenis', ['masuk', 'keluar']);
                $table->integer('jumlah');
                $table->date('tanggal');
                $table->timestamps();
                $table->foreign('supplier_id')->references('id')->on('supplier')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_barang');
    }
};
