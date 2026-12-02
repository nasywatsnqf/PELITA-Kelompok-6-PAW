<?php

namespace App\Http\Controllers;

use App\Models\DailyNote;
use App\Models\Laporan;
use App\Models\WhisperWall;
use App\Support\WhisperDummy;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        return view('dashboard', [
            'laporanAktif' => Laporan::where('user_id', $userId)->where('status', 'terkirim')->count(),
            'catatanAman'  => DailyNote::where('user_id', $userId)->count(),
            'whisperWall'  => WhisperWall::where('user_id', $userId)->count(),

            // Cerita terbaru dari semua orang, lalu cerita contoh
            'whisperPosts' => WhisperWall::with('user')->latest()->take(12)->get(),
            'dummyPosts'   => collect(WhisperDummy::posts()),
        ]);
    }
}