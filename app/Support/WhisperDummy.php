<?php

namespace App\Support;

class WhisperDummy
{
    // Cerita contoh yang dipakai bersama oleh Beranda dan Whisper Wall
    public static function posts(): array
    {
        return [
            [
                'name'    => 'Anonim #248',
                'time'    => '15 menit yang lalu',
                'content' => 'Rasanya lelah sekali menghadapi hari yang panjang. Kadang aku hanya ingin beristirahat sejenak dan tidak memikirkan semua hal sekaligus. Semoga besok terasa lebih ringan.',
                'hug'     => 42,
                'support' => 18,
            ],
            [
                'name'    => 'Anonim #247',
                'time'    => '45 menit yang lalu',
                'content' => 'Hari ini aku sempat merasa gagal karena rencana yang sudah disusun tidak berjalan sesuai harapan. Tapi aku ingin mencoba lagi dan percaya bahwa proses kecil tetap berarti.',
                'hug'     => 56,
                'support' => 31,
            ],
            [
                'name'    => 'Anonim #246',
                'time'    => '2 jam yang lalu',
                'content' => 'Sudah lama aku berusaha menyesuaikan diri dengan lingkungan baru. Tidak selalu mudah, tetapi aku mulai belajar bahwa meminta bantuan bukan berarti aku lemah.',
                'hug'     => 89,
                'support' => 44,
            ],
            [
                'name'    => 'Anonim #245',
                'time'    => '3 jam yang lalu',
                'content' => 'Setiap orang punya waktu dan jalannya masing-masing. Tidak apa-apa berjalan perlahan selama kita tetap berusaha menjaga diri dan terus melangkah.',
                'hug'     => 34,
                'support' => 12,
            ],
        ];
    }
}