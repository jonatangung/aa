<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('supplier')) return;
        if (!Schema::hasColumn('supplier', 'harga_jual')) {
            Schema::table('supplier', function (Blueprint $table) {
                $table->decimal('harga_jual', 15, 2)->default(0)->after('harga');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('supplier')) return;
        if (Schema::hasColumn('supplier', 'harga_jual')) {
            Schema::table('supplier', function (Blueprint $table) {
                $table->dropColumn('harga_jual');
            });
        }
    }
};
