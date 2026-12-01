
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan - PELITA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0 15px 30px;
            font-family: Arial, sans-serif;
            background: #fff9fa;
            color: #702536;
        }

        /* NAVBAR */
        .navbar {
            width: calc(100% + 30px);
            height: 92px;
            margin-left: -15px;
            padding: 0 5%;
            background: white;
            border-bottom: 1px solid #eadfe2;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand img {
            width: 185px;
            height: auto;
            display: block;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-menu a {
            color: #a45c6d;
            text-decoration: none;
            font-size: 13px;
            white-space: nowrap;
        }

        .nav-menu a.active {
            color: #702536;
            font-weight: bold;
        }

        .nav-profile {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #f8edf0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #702536 !important;
        }

        /* CONTAINER */
        .container {
            max-width: 780px;
            margin: 35px auto;
            padding: 30px;
            background: white;
            border: 1px solid #eadfe2;
            border-radius: 13px;
        }

        h2 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #bd7180;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .ticket {
            background: #fff1f4;
            padding: 13px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 24px;
        }

        /* SECTION */
        .section {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #f0e3e6;
        }

        .section h3 {
            font-size: 15px;
            margin: 0 0 7px;
        }

        .section p {
            font-size: 12px;
            color: #a56b77;
            margin: 0 0 13px;
            line-height: 1.5;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin: 13px 0 7px;
        }

        input[type="date"],
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #e8cdd4;
            border-radius: 7px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            background: white;
            color: #702536;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* CHECKBOX */
        .choices {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .choice {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px;
            border: 1px solid #ead5da;
            border-radius: 7px;
            font-size: 12px;
            font-weight: normal;
            margin: 0;
        }

        .choice input {
            accent-color: #702536;
        }

        /* BUKTI DIGITAL */
        .bukti-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 13px;
            margin-bottom: 10px;
            border: 1px solid #ead5da;
            border-radius: 7px;
        }

        .bukti-name {
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .bukti-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .btn-view {
            white-space: nowrap;
        }

        .btn-delete-bukti {
            width: 38px;
            height: 38px;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #ead5da;
            border-radius: 7px;
            background: white;
            color: #b33b50;
            cursor: pointer;
        }

        .btn-delete-bukti:hover {
            background: #fff1f4;
        }

        /* ERROR */
        .error {
            color: #c0394b;
            font-size: 12px;
            margin-bottom: 15px;
        }

        /* BUTTON */
        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 11px 18px;
            border: 1px solid #e8cdd4;
            border-radius: 7px;
            background: white;
            color: #702536;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-save {
            background: #702536;
            color: white;
            border-color: #702536;
        }

        .btn-save:hover {
            background: #8b3549;
        }

        @media(max-width: 650px) {
            .navbar {
                height: auto;
                min-height: 80px;
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-brand img {
                width: 150px;
            }

            .nav-menu {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .container {
                padding: 20px 15px;
                margin: 25px auto;
            }

            .choices {
                grid-template-columns: 1fr;
            }

            .bukti-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .bukti-actions {
                width: 100%;
                justify-content: flex-end;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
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

        <a href="#" class="nav-profile" aria-label="Profil">
            <svg width="15" height="15" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round">
                <circle cx="12" cy="8" r="3.5"/>
                <path d="M5 21c0-4 2.8-6.5 7-6.5s7 2.5 7 6.5"/>
            </svg>
        </a>
    </div>
</nav>

<div class="container">

    <h2>Edit Laporan</h2>

    <p class="subtitle">
        Perbarui informasi laporan yang sudah kamu buat.
        Pastikan informasi yang dimasukkan sudah sesuai.
    </p>

    <div class="ticket">
        Kode Tiket: <strong>{{ $laporan->kode_tiket }}</strong>
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $kategoriTerpilih = old(
            'kategori_insiden',
            $laporan->kategori_insiden ?? []
        );

        if (!is_array($kategoriTerpilih)) {
            $kategoriTerpilih = [];
        }
    @endphp

    <form action="{{ route('laporan.lengkapi.store', $laporan->id) }}"
          method="POST">
        @csrf

        <!-- 01 KATEGORI INSIDEN -->
        <div class="section">
            <h3>01. Kategori Insiden</h3>
            <p>Pilih kategori yang sesuai dengan kejadian.</p>

            <div class="choices">
                @foreach([
                    'Kekerasan Seksual',
                    'Perundungan',
                    'Diskriminasi',
                    'Kekerasan Fisik',
                    'Lainnya'
                ] as $kategori)
                    <label class="choice">
                        <input type="checkbox"
                               name="kategori_insiden[]"
                               value="{{ $kategori }}"
                               @checked(in_array($kategori, $kategoriTerpilih))>
                        {{ $kategori }}
                    </label>
                @endforeach
            </div>
        </div>

        <!-- 02 WAKTU KEJADIAN -->
        <div class="section">
            <h3>02. Waktu Kejadian</h3>
            <p>Perbarui tanggal terjadinya insiden.</p>

            <label>Tanggal Kejadian</label>
            <input type="date"
                   name="tanggal_kejadian"
                   max="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal_kejadian', $laporan->tanggal_kejadian?->format('Y-m-d')) }}">
        </div>

        <!-- 03 LOKASI KEJADIAN -->
        <div class="section">
            <h3>03. Lokasi Kejadian</h3>
            <p>Jelaskan lokasi terjadinya insiden.</p>

            <textarea name="lokasi"
                      placeholder="Masukkan lokasi kejadian...">{{ old('lokasi', $laporan->lokasi) }}</textarea>
        </div>

        <!-- 04 PIHAK TERLIBAT -->
        <div class="section">
            <h3>04. Pihak yang Terlibat</h3>
            <p>Tambahkan informasi pihak yang terlibat jika diketahui.</p>

            <textarea name="pihak_terlibat"
                      placeholder="Masukkan informasi pihak yang terlibat...">{{ old('pihak_terlibat', $laporan->pihak_terlibat) }}</textarea>
        </div>

        <!-- 05 KRONOLOGI -->
        <div class="section">
            <h3>05. Kronologi Kejadian</h3>
            <p>Ceritakan urutan kejadian secara jelas dan sesuai yang dialami.</p>

            <textarea name="kronologi"
                      required
                      placeholder="Tuliskan kronologi kejadian...">{{ old('kronologi', $laporan->kronologi) }}</textarea>
        </div>

        <!-- 06 PREFERENSI -->
        <div class="section">
            <h3>06. Preferensi Tindak Lanjut</h3>
            <p>Pilih pihak atau bentuk penanganan laporan yang diinginkan.</p>

            <select name="preferensi_tindak_lanjut" required>
                <option value="">Pilih preferensi</option>

                <option value="arsip_pribadi"
                    @selected(old('preferensi_tindak_lanjut', $laporan->preferensi_tindak_lanjut) == 'arsip_pribadi')>
                    Arsip Pribadi
                </option>

                <option value="satgas_ppks"
                    @selected(old('preferensi_tindak_lanjut', $laporan->preferensi_tindak_lanjut) == 'satgas_ppks')>
                    Satgas PPKS
                </option>

                <option value="lbh"
                    @selected(old('preferensi_tindak_lanjut', $laporan->preferensi_tindak_lanjut) == 'lbh')>
                    LBH
                </option>
            </select>
        </div>

        <!-- 07 BUKTI DIGITAL -->
        <div class="section">
            <h3>07. Bukti Digital</h3>
            <p>Bukti digital yang sudah dilampirkan pada laporan ini.</p>

            @forelse($laporan->buktiDigitals as $bukti)
                <div class="bukti-item">

                    <strong class="bukti-name">
                        {{ $bukti->nama_file }}
                    </strong>

                        <form action="{{ route('bukti.destroy', $bukti->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus bukti ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn-delete-bukti"
                                    title="Hapus bukti">
                                <svg width="17" height="17"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6l-1 14H6L5 6"></path>
                                    <path d="M10 11v6"></path>
                                    <path d="M14 11v6"></path>
                                    <path d="M9 6V4h6v2"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <p>Belum ada bukti digital yang dilampirkan.</p>
            @endforelse
        </div>

        <!-- BUTTON -->
        <div class="buttons">
            <a href="{{ route('laporan.index') }}" class="btn">
                Batal
            </a>

            <button type="submit" class="btn btn-save">
                Simpan Perubahan →
            </button>
        </div>

    </form>

</div>

</body>
</html>

