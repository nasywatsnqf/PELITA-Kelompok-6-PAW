
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BuktiDigitalController;
use App\Http\Controllers\DailyNoteController;
use App\Http\Controllers\NotePinController;
use App\Http\Controllers\NoteAttachmentController;
use App\Http\Controllers\NoteExportController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('laporan.create');
});

// Halaman laporan
Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/laporan/buat', [LaporanController::class, 'create'])
    ->name('laporan.create');

Route::post('/laporan', [LaporanController::class, 'store'])
    ->name('laporan.store');

// Upload bukti digital
Route::post('/laporan/{laporan}/bukti', [BuktiDigitalController::class, 'store'])
    ->name('bukti.store');

// Hapus bukti digital
Route::delete('/bukti/{buktiDigital}', [BuktiDigitalController::class, 'destroy'])
    ->name('bukti.destroy');

Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])
    ->name('laporan.destroy');

// Fitur Lengkapi Informasi Kasus
Route::get('/laporan/{laporan}/lengkapi', [LaporanController::class, 'lengkapi'])
    ->name('laporan.lengkapi');

Route::post('/laporan/{laporan}/lengkapi', [LaporanController::class, 'simpanLengkapi'])
    ->name('laporan.lengkapi.store');

Route::get('/bukti/{bukti}', [LaporanController::class, 'lihatBukti'])
    ->name('bukti.show');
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
});
