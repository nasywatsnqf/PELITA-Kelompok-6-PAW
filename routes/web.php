<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BuktiDigitalController;
use App\Http\Controllers\DailyNoteController;
use App\Http\Controllers\NotePinController;
use App\Http\Controllers\NoteAttachmentController;
use App\Http\Controllers\NoteExportController;
use App\Http\Controllers\WhisperWallController;
use App\Http\Controllers\DashboardController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('laporan.create');
});

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// Halaman laporan
Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/laporan/buat', [LaporanController::class, 'create'])
    ->name('laporan.create');

Route::post('/laporan', [LaporanController::class, 'store'])
    ->name('laporan.store');

// Upload dan hapus bukti
Route::post('/laporan/{laporan}/bukti', [BuktiDigitalController::class, 'store'])
    ->name('bukti.store');

Route::delete('/bukti/{buktiDigital}', [BuktiDigitalController::class, 'destroy'])
    ->name('bukti.destroy');

Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])
    ->name('laporan.destroy');

// Melengkapi laporan
Route::get('/laporan/{laporan}/lengkapi', [LaporanController::class, 'lengkapi'])
    ->name('laporan.lengkapi');

Route::post('/laporan/{laporan}/lengkapi', [LaporanController::class, 'simpanLengkapi'])
    ->name('laporan.lengkapi.store');

Route::get('/bukti/{bukti}', [LaporanController::class, 'lihatBukti'])
    ->name('bukti.show');
// Whisper Wall
Route::prefix('whisper-wall')->name('whisper-wall.')->group(function () {
    Route::get('/', [WhisperWallController::class, 'index'])->name('index');
    Route::post('/', [WhisperWallController::class, 'store'])->name('store');
    Route::post('/{whisperWall}/react/{type}', [WhisperWallController::class, 'react'])->name('react');
    Route::put('/{whisperWall}', [WhisperWallController::class, 'update'])->name('update');
    Route::delete('/{whisperWall}', [WhisperWallController::class, 'destroy'])->name('destroy');
});
// Route yang memerlukan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profil
    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profil');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profil.update');

    Route::delete('/profil/foto', [ProfileController::class, 'deletePhoto'])
        ->name('profil.photo.destroy');

    Route::delete('/profil', [ProfileController::class, 'destroy'])
        ->name('profil.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Catatan: PIN
    Route::post('catatan/kunci-semua', [NotePinController::class, 'lockAll'])
        ->name('catatan.lock-all');

    Route::post('catatan/reset-pin', [NotePinController::class, 'reset'])
        ->name('catatan.pin-reset');

    Route::post('catatan/{dailyNote}/buka', [NotePinController::class, 'unlock'])
        ->name('catatan.unlock');

    Route::post('catatan/{dailyNote}/kunci', [NotePinController::class, 'lock'])
        ->name('catatan.lock');

    // Lampiran dan ekspor catatan
    Route::get('catatan/lampiran/{attachment}', [NoteAttachmentController::class, 'show'])
        ->name('catatan.attachment');

    Route::get('catatan/bukti-linimasa', [NoteExportController::class, 'timeline'])
        ->name('catatan.timeline');

    // CRUD catatan
    Route::resource('catatan', DailyNoteController::class)
        ->parameters(['catatan' => 'dailyNote'])
        ->except(['create', 'show']);

    Route::patch('catatan/{dailyNote}/pin', [DailyNoteController::class, 'togglePin'])
        ->name('catatan.pin');
    });    