<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('no_pembayaran', 50)->nullable();
            $table->foreignId('servis_id')->nullable()->constrained('servis')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal')->nullable();
            $table->enum('metode', ['tunai', 'transfer', 'qris', 'debit', 'kredit'])->default('tunai');
            $table->decimal('jumlah_bayar', 15, 2)->default(0);
            $table->string('no_referensi', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
