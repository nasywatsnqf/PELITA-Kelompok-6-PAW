<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DailyNoteController;
use App\Http\Controllers\NotePinController;
use App\Http\Controllers\NoteAttachmentController;
use App\Http\Controllers\NoteExportController;
use App\Http\Controllers\WhisperWallController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('catatan/kunci-semua', [NotePinController::class, 'lockAll'])->name('catatan.lock-all');
    Route::post('catatan/reset-pin', [NotePinController::class, 'reset'])->name('catatan.pin-reset');
    Route::post('catatan/{dailyNote}/buka', [NotePinController::class, 'unlock'])->name('catatan.unlock');
    Route::post('catatan/{dailyNote}/kunci', [NotePinController::class, 'lock'])->name('catatan.lock');
    Route::get('catatan/lampiran/{attachment}', [NoteAttachmentController::class, 'show'])->name('catatan.attachment');
    Route::get('catatan/bukti-linimasa', [NoteExportController::class, 'timeline'])->name('catatan.timeline');

    Route::resource('catatan', DailyNoteController::class)
        ->parameters(['catatan' => 'dailyNote'])
        ->except(['create', 'show']);

    Route::patch('catatan/{dailyNote}/pin', [DailyNoteController::class, 'togglePin'])
        ->name('catatan.pin');
    // Whisper Wall
    Route::prefix('whisper-wall')->name('whisper-wall.')->group(function () {
        Route::get('/', [WhisperWallController::class, 'index'])->name('index');
        Route::post('/', [WhisperWallController::class, 'store'])->name('store');
        Route::post('/{whisperWall}/react/{type}', [WhisperWallController::class, 'react'])->name('react');
        Route::put('/{whisperWall}', [WhisperWallController::class, 'update'])->name('update');
        Route::delete('/{whisperWall}', [WhisperWallController::class, 'destroy'])->name('destroy');
    });
});