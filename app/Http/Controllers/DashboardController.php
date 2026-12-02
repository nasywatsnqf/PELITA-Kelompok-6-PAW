<?php

namespace App\Http\Controllers;

use App\Models\DailyNote;
use App\Models\Laporan;
use App\Models\WhisperWall;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        return view('dashboard', [
            'laporanAktif' => Laporan::where('user_id', $userId)->where('status', 'terkirim')->count(),
            'catatanAman'  => DailyNote::where('user_id', $userId)->count(),
            // whisperwall yang dikirim user sendiri, bukan total whisper wall
            'whisperWall'  => WhisperWall::where('user_id', $userId)->count(),
        ]);
    }
}