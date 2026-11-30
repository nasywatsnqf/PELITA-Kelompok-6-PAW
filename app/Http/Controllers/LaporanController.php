<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\BuktiDigital;

class LaporanController extends Controller
{
     // Menampilkan riwayat laporan
    public function index()
    {
        $laporans = Laporan::latest()->get();

        return view('laporan.index', compact('laporans'));
    }

    // Menampilkan formulir laporan
    public function create()
    {
        return view('laporan.create');
    }

    // Menyimpan laporan baru
    
public function store(Request $request)
{
    $validated = $request->validate([
        'kategori_insiden' => 'required|array|min:1',
        'tanggal_kejadian' => 'nullable|date',
        'lokasi' => 'nullable|string|max:1000',
        'pihak_terlibat' => 'nullable|string|max:1000',
        'kronologi' => 'required|string',
        'preferensi_tindak_lanjut' => 'required|in:arsip_pribadi,satgas_ppks,lbh',
        'aksi' => 'required|in:draf,kirim',

        // Validasi bukti digital
        'bukti' => 'nullable|array',
        'bukti.*' => 'file|mimes:jpg,jpeg,png,pdf,mp3,wav,mp4,mov|max:20480',
    ]);

    // Simpan laporan
    $laporan = Laporan::create([
        'user_id' => auth()->id(),
        'kode_tiket' => 'PLT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
        'kategori_insiden' => $validated['kategori_insiden'],
        'tanggal_kejadian' => $validated['tanggal_kejadian'] ?? null,
        'lokasi' => $validated['lokasi'] ?? null,
        'pihak_terlibat' => $validated['pihak_terlibat'] ?? null,
        'kronologi' => $validated['kronologi'],
        'preferensi_tindak_lanjut' => $validated['preferensi_tindak_lanjut'],
        'status' => $validated['aksi'] === 'draf'
            ? 'draft'
            : 'terkirim',
    ]);

    // Simpan file bukti digital
    if ($request->hasFile('bukti')) {
        foreach ($request->file('bukti') as $file) {

            $path = $file->store(
                'bukti-digital/' . $laporan->id,
                'local'
            );

            $laporan->buktiDigitals()->create([
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
                'mime_type' => $file->getMimeType(),
                'ukuran_file' => $file->getSize(),
            ]);
        }
    }

    $pesan = $validated['aksi'] === 'draf'
        ? 'Laporan berhasil disimpan sebagai draf.'
        : 'Laporan berhasil dikirim.';

    return redirect()
        ->route('laporan.index')
        ->with('success', $pesan . ' Kode tiket: ' . $laporan->kode_tiket);
}

public function destroy(Laporan $laporan)
{
    // Hapus semua file bukti digital dari penyimpanan
    foreach ($laporan->buktiDigitals as $bukti) {
        Storage::disk('local')->delete($bukti->path_file);
    }

    // Hapus laporan beserta data bukti digital terkait
    $laporan->delete();

    return redirect()
        ->route('laporan.index')
        ->with('success', 'Laporan berhasil dihapus.');
}
    public function lengkapi(Laporan $laporan)
{
    return view('laporan.lengkapi', compact('laporan'));
}

public function lihatBukti(BuktiDigital $bukti)
{
    $disk = Storage::disk('local');

    // Periksa apakah file tersedia
    if (!$disk->exists($bukti->path_file)) {
        abort(404, 'File bukti tidak ditemukan.');
    }

    // Ambil lokasi file sebenarnya
    $path = $disk->path($bukti->path_file);

    // Deteksi tipe file berdasarkan isi file
    $mimeType = mime_content_type($path);

    // Tampilkan file langsung di browser
    return response()->file($path, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline; filename="' .
            basename($bukti->nama_file) . '"',
        'X-Content-Type-Options' => 'nosniff',
    ]);
}
public function simpanLengkapi(Request $request, Laporan $laporan)
{
    $validated = $request->validate([
        'kategori_insiden' => 'required|array|min:1',
        'kategori_insiden.*' => 'required|string',

        'tanggal_kejadian' => 'nullable|date',
        'lokasi' => 'nullable|string|max:1000',
        'pihak_terlibat' => 'nullable|string|max:1000',
        'kronologi' => 'required|string',
        'preferensi_tindak_lanjut' => 'required|in:arsip_pribadi,satgas_ppks,lbh',
    ]);

    $laporan->update($validated);

    return redirect()
        ->route('laporan.index')
        ->with('success', 'Laporan berhasil diperbarui.');
}
}

