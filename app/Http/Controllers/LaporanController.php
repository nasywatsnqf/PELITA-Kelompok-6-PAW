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

    // Perbarui data laporan
    $laporan->kategori_insiden = $validated['kategori_insiden'];
    $laporan->tanggal_kejadian = $validated['tanggal_kejadian'] ?? null;
    $laporan->lokasi = $validated['lokasi'] ?? null;
    $laporan->pihak_terlibat = $validated['pihak_terlibat'] ?? null;
    $laporan->kronologi = $validated['kronologi'];
    $laporan->preferensi_tindak_lanjut = $validated['preferensi_tindak_lanjut'];

    $laporan->save();

    return redirect()
        ->route('laporan.index')
        ->with('success', 'Laporan berhasil diperbarui.');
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

}

