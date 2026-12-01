
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lengkapi', function (Blueprint $table) {
            $table->id();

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

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lengkapi');
    }
};
