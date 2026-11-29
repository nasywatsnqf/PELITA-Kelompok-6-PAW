
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Informasi Kasus - PELITA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #fff9fa;
            color: #702536;
        }

        .container {
            max-width: 780px;
            margin: auto;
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
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin: 13px 0 7px;
        }

        input[type="date"], textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #e8cdd4;
            border-radius: 7px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            background: white;
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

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

        .error {
            color: #c0394b;
            font-size: 12px;
            margin-bottom: 15px;
        }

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

        @media(max-width: 550px) {
            .container {
                padding: 20px 15px;
            }

            .choices {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Lengkapi Informasi Kasus</h2>

    <p class="subtitle">
        Tambahkan informasi pendukung agar gambaran kasus menjadi lebih lengkap.
        Seluruh pertanyaan bersifat opsional.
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

    <form action="{{ route('laporan.lengkapi.store', $laporan->id) }}" method="POST">
        @csrf

        <div class="section">
            <h3>01. Frekuensi Kejadian</h3>
            <p>Seberapa sering kejadian tersebut terjadi?</p>

            <select name="frekuensi_kejadian">
                <option value="">Pilih frekuensi</option>
                <option value="pertama_kali" @selected(old('frekuensi_kejadian', $detail?->frekuensi_kejadian) == 'pertama_kali')>Baru pertama kali</option>
                <option value="beberapa_kali" @selected(old('frekuensi_kejadian', $detail?->frekuensi_kejadian) == 'beberapa_kali')>Beberapa kali</option>
                <option value="berulang_kali" @selected(old('frekuensi_kejadian', $detail?->frekuensi_kejadian) == 'berulang_kali')>Terjadi berulang kali</option>
                <option value="tidak_yakin" @selected(old('frekuensi_kejadian', $detail?->frekuensi_kejadian) == 'tidak_yakin')>Tidak yakin</option>
            </select>

            <label>Tanggal kejadian terakhir</label>
            <input type="date" name="tanggal_terakhir"
                max="{{ date('Y-m-d') }}"
                value="{{ old('tanggal_terakhir', $detail?->tanggal_terakhir?->format('Y-m-d')) }}">
        </div>

        <div class="section">
            <h3>02. Saksi atau Pihak yang Mengetahui</h3>
            <p>Apakah ada orang yang melihat atau mengetahui kejadian tersebut?</p>

            <select name="ada_saksi">
                <option value="">Pilih jawaban</option>
                <option value="ada" @selected(old('ada_saksi', $detail?->ada_saksi) == 'ada')>Ada</option>
                <option value="tidak_ada" @selected(old('ada_saksi', $detail?->ada_saksi) == 'tidak_ada')>Tidak ada</option>
                <option value="tidak_yakin" @selected(old('ada_saksi', $detail?->ada_saksi) == 'tidak_yakin')>Tidak yakin</option>
            </select>

            <label>Keterangan tambahan</label>
            <textarea name="keterangan_saksi" placeholder="Tuliskan informasi tambahan jika ada. Tidak perlu mencantumkan nama lengkap.">{{ old('keterangan_saksi', $detail?->keterangan_saksi) }}</textarea>
        </div>

        <div class="section">
            <h3>03. Dampak yang Dialami</h3>
            <p>Bagaimana kejadian tersebut memengaruhi aktivitas atau keseharian?</p>

            <textarea name="dampak" placeholder="Tuliskan dampak yang ingin disampaikan...">{{ old('dampak', $detail?->dampak) }}</textarea>
        </div>

        <div class="section">
            <h3>04. Riwayat Pelaporan</h3>
            <p>Apakah kejadian ini pernah disampaikan atau dilaporkan sebelumnya?</p>

            <select name="riwayat_pelaporan">
                <option value="">Pilih jawaban</option>
                <option value="belum_pernah" @selected(old('riwayat_pelaporan', $detail?->riwayat_pelaporan) == 'belum_pernah')>Belum pernah</option>
                <option value="pernah_disampaikan" @selected(old('riwayat_pelaporan', $detail?->riwayat_pelaporan) == 'pernah_disampaikan')>Pernah disampaikan kepada orang lain</option>
                <option value="pernah_dilaporkan" @selected(old('riwayat_pelaporan', $detail?->riwayat_pelaporan) == 'pernah_dilaporkan')>Pernah dilaporkan kepada pihak tertentu</option>
            </select>

            <label>Keterangan tindak lanjut</label>
            <textarea name="detail_riwayat" placeholder="Ceritakan tindak lanjut yang pernah dilakukan jika ada...">{{ old('detail_riwayat', $detail?->detail_riwayat) }}</textarea>
        </div>

        <div class="section">
            <h3>05. Kebutuhan Bantuan</h3>
            <p>Bantuan seperti apa yang diharapkan?</p>

            @php
                $bantuanTerpilih = old(
                    'kebutuhan_bantuan',
                    $detail?->kebutuhan_bantuan ?? []
                );
            @endphp

            <div class="choices">
                @foreach([
                    'pendampingan' => 'Pendampingan',
                    'konseling' => 'Konseling',
                    'perlindungan' => 'Perlindungan',
                    'mediasi' => 'Mediasi',
                    'konsultasi_hukum' => 'Konsultasi hukum',
                    'lainnya' => 'Lainnya'
                ] as $value => $label)
                    <label class="choice">
                        <input type="checkbox"
                            name="kebutuhan_bantuan[]"
                            value="{{ $value }}"
                            @checked(in_array($value, $bantuanTerpilih))>
                        {{ $label }}
                    </label>
                @endforeach
            </div>

            <label>Keterangan tambahan</label>
            <textarea name="keterangan_bantuan" placeholder="Tuliskan kebutuhan bantuan lainnya jika ada...">{{ old('keterangan_bantuan', $detail?->keterangan_bantuan) }}</textarea>
        </div>

        <div class="buttons">
            <a href="{{ route('laporan.index') }}" class="btn">Kembali</a>

            <button type="submit" class="btn btn-save">
                Simpan Informasi →
            </button>
        </div>

    </form>
</div>
</body>
</html>
