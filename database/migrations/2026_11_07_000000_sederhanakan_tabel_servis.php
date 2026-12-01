<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('servis')) {
            return;
        }

        Schema::table('servis', function (Blueprint $table) {
            $columns = [
                'tanggal_selesai',
                'kilometer',
                'diagnosa',
                'total_jasa',
                'total_sparepart',
                'diskon',
                'total_bayar',
                'status_bayar',
            ];
            $drop = [];
            foreach ($columns as $col) {
                if (Schema::hasColumn('servis', $col)) {
                    $drop[] = $col;
                }
            }
            if (!empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }

    public function down(): void
    {
        // no-op: legacy columns
    }
};
