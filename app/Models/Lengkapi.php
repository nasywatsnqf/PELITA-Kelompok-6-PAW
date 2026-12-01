<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lengkapi extends Model
{
    protected $table = 'lengkapi';

    protected $fillable = [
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
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terakhir' => 'date',
            'kebutuhan_bantuan' => 'array',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }
}
