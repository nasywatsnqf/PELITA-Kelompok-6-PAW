
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - PELITA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: Arial, sans-serif;
            color: #702536;
            background: #fff9fa;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px 26px;
            background: white;
            border: 1px solid #e8e8e8;
            border-radius: 15px;
            box-shadow: 0 1px 3px #00000008;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        h3 {
            margin: 0 0 7px;
            font-size: 18px;
            color: #702536;
        }

        .subtitle {
            margin: 0;
            color: #c66b7b;
            font-size: 13px;
            line-height: 1.6;
        }

        /* TOMBOL BUAT LAPORAN BARU */
        .btn-create {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            background: #702536;
            border: 1px solid #702536;
            border-radius: 8px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .btn-create:hover {
            background: #8b3549;
            border-color: #8b3549;
            color: white;
            transform: translateY(-1px);
        }

        /* NOTIFIKASI */
        .success {
            padding: 12px;
            margin-bottom: 15px;
            background: #eaf5ef;
            color: #286b48;
            border-radius: 7px;
            font-size: 13px;
        }

        .error {
            padding: 12px;
            margin-bottom: 15px;
            background: #fff0f0;
            color: #b42323;
            border-radius: 7px;
            font-size: 12px;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #eadfe2;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            padding: 15px 12px;
            background: #fbf1f4;
            color: #87404e;
            font-size: 11px;
            text-align: left;
            text-transform: uppercase;
        }

        td {
            padding: 15px 12px;
            border-top: 1px solid #eee8ea;
            font-size: 12px;
            vertical-align: middle;
        }

        .ticket {
            font-weight: bold;
            white-space: nowrap;
        }

        .category {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .date {
            color: #c66b7b;
            font-size: 11px;
        }

        .pathway {
            color: #bd6273;
            line-height: 1.5;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 20px;
            background: #dcece7;
            color: #426b60;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status.draft {
            background: #fff0d9;
            color: #94652b;
        }

        .status.sent {
            background: #dcece7;
            color: #426b60;
        }

        /* TOMBOL TINDAKAN */
        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 8px 10px;
            border: 1px solid #e8cdd4;
            border-radius: 5px;
            background: white;
            color: #702536;
            font-size: 11px;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .btn:hover {
            background: #702536;
            border-color: #702536;
            color: white;
        }

        .btn.primary {
            background: white;
            border-color: #e8cdd4;
            color: #702536;
        }

        .btn.primary:hover {
            background: #702536;
            color: white;
        }

        .btn.delete {
            background: white;
            border-color: #e8cdd4;
            color: #702536;
        }

        .btn.delete:hover {
            background: #702536;
            border-color: #702536;
            color: white;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #a56b77;
        }
        .navbar {
            width: 100%;
            height: 78px;
            padding: 0 5%;
            background: white;
            border-bottom: 1px solid #f1e6e9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand img {
            width: 180px;
            height: auto;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            color: #914b5e;
            text-decoration: none;
            font-size: 13px;
        }

        .nav-menu a.active {
            color: #641c32;
            font-weight: bold;
        }

        .nav-profile {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #f8edf0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* RESPONSIVE */
        @media (max-width: 650px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 20px 14px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<nav class="navbar">
    <div class="nav-brand">
        <img src="{{ asset('images/logo-pelita.png') }}" alt="Pelita">
    </div>

    <div class="nav-menu">
        <a href="#">Beranda</a>
        <a href="{{ route('laporan.create') }}" class="active">
            Buat Laporan Khusus
        </a>
        <a href="#">Catatan</a>
        <a href="#">Whisper Wall</a>
        <a href="#" class="nav-profile">♟</a>
    </div>
</nav>
<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <div>
            <h3>Riwayat Laporan Kasus Tersimpan</h3>

            <p class="subtitle">
                Semua catatan laporan yang telah Anda buat.
                Anda dapat menambah bukti atau menghapus laporan.
            </p>
        </div>
        <a href="{{ route('laporan.create') }}" class="btn-create">
            + Buat Laporan Baru
        </a>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- TABEL RIWAYAT --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Kode Tiket / ID Anonim</th>
                    <th>Kategori & Tanggal Kejadian</th>
                    <th>Preferensi Alur</th>
                    <th>Status Perlindungan</th>
                    <th>Tindakan Kontrol</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporans as $laporan)
                    <tr>

                        {{-- KODE TIKET --}}
                        <td class="ticket">
                            #{{ $laporan->kode_tiket }}
                        </td>

                        {{-- KATEGORI DAN TANGGAL --}}
                        <td>
                            <div class="category">
                                {{ is_array($laporan->kategori_insiden)
                                    ? implode(', ', $laporan->kategori_insiden)
                                    : $laporan->kategori_insiden }}
                            </div>

                            <div class="date">
                                Dilaporkan:
                                {{ $laporan->created_at->format('d M Y') }}
                            </div>
                        </td>

                        {{-- PREFERENSI ALUR --}}
                        <td class="pathway">
                            @switch($laporan->preferensi_tindak_lanjut)

                                @case('arsip_pribadi')
                                    Arsip Pribadi
                                    @break

                                @case('satgas_ppks')
                                    Satgas PPKS Kampus
                                    @break

                                @case('lbh')
                                    LBH & Lembaga Bantuan Hukum
                                    @break

                                @default
                                    {{ $laporan->preferensi_tindak_lanjut }}

                            @endswitch
                        </td>

                        {{-- STATUS --}}
                        <td>
                            <span class="status {{ $laporan->status === 'draft' ? 'draft' : 'sent' }}">
                                {{ $laporan->status === 'draft'
                                    ? '● Draf Tersimpan'
                                    : '● Sedang Diproses' }}
                            </span>
                        </td>

                        {{-- TINDAKAN KONTROL --}}
                        <td>
                            <div class="actions">

                                {{-- TAMBAH BUKTI --}}
                                <form
                                    action="{{ route('bukti.store', $laporan->id) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                >
                                    @csrf

                                    <label class="btn primary">
                                        + Bukti Baru

                                        <input
                                            type="file"
                                            name="bukti[]"
                                            multiple
                                            accept=".jpg,.jpeg,.png,.pdf,.mp3,.wav,.mp4,.mov"
                                            required
                                            onchange="this.form.submit()"
                                            style="display: none;"
                                        >
                                    </label>
                                </form>

                                {{-- LENGKAPI namanya ku ganti --}}
                                <a
                                    href="{{ route('laporan.lengkapi', $laporan->id) }}"
                                    class="btn"
                                >
                                    Edit Laporan
                                </a>

                                {{-- HAPUS LAPORAN --}}
                                <form
                                    action="{{ route('laporan.destroy', $laporan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus laporan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn delete" type="submit">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada laporan tersimpan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>




