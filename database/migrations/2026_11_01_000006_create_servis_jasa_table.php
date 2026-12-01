<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis_jasa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->cascadeOnDelete();
            $table->foreignId('jasa_servis_id')->constrained('jasa_servis')->cascadeOnDelete();
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 15, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis_jasa');
    }
};
