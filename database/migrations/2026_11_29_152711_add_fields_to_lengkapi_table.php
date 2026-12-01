
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lengkapi', function (Blueprint $table) {
            $table->foreignId('laporan_id')
                ->unique()
                ->constrained('laporans')
                ->cascadeOnDelete();

            $table->string('frekuensi_kejadian')->nullable();
            $table->date('tanggal_terakhir')->nullable();
            $table->string('ada_saksi')->nullable();
            $table->text('keterangan_saksi')->nullable();
            $table->text('dampak')->nullable();
            $table->string('riwayat_pelaporan')->nullable();
            $table->text('detail_riwayat')->nullable();
            $table->json('kebutuhan_bantuan')->nullable();
            $table->text('keterangan_bantuan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lengkapi', function (Blueprint $table) {
            $table->dropForeign(['laporan_id']);
            $table->dropUnique(['laporan_id']);

            $table->dropColumn([
                'laporan_id',
                'frekuensi_kejadian',
                'tanggal_terakhir',
                'ada_saksi',
                'keterangan_saksi',
                'dampak',
                'riwayat_pelaporan',
                'detail_riwayat',
                'kebutuhan_bantuan',
                'keterangan_bantuan',
            ]);
        });
    }
};
