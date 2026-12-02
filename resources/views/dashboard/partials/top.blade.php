<!-- Hero dan Statistik -->
<section class="dashboard-hero">
    <div class="dashboard-hero-copy">
        <h1>Halo, Kamu Berada di Ruang yang Aman.</h1>
        <p>
            Suaramu berharga dan keputusan ada sepenuhnya di tanganmu.
            Identitas, berkas, dan jejak digitalmu di sini dirahasiakan tanpa kompromi.
        </p>
    </div>

        <div class="dashboard-stats" aria-label="Statistik aktivitas">
        <div class="dashboard-stat">
            <strong>{{ $laporanAktif }}</strong>
            <span>Laporan Aktif</span>
        </div>
        <div class="dashboard-stat">
            <strong>{{ $catatanAman }}</strong>
            <span>Catatan Aman</span>
        </div>
        <div class="dashboard-stat">
            <strong>{{ $whisperWall }}</strong>
            <span>Whisper Wall</span>
        </div>
    </div>
</section>

<!-- Aksi Cepat dan Modul Layanan -->
<section class="quick-section">
    <div class="quick-heading">
        <h2>▦ Aksi Cepat &amp; Modul Layanan</h2>
        <p>Pilih bantuan yang sesuai kebutuhan Anda</p>
    </div>

    <div class="quick-grid">
        <!-- Kartu 1: Buat Laporan -->
        <a href="{{ route('laporan.create') }}" class="quick-card">
            <span class="quick-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 19 6v5c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-3Z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </span>
            <h3>Buat Laporan Kasus Baru</h3>
            <p>Laporkan perundungan atau pelecehan seksual secara bertahap dengan perlindungan nama samaran.</p>
            <span class="quick-card-footer">
                Mulai Melapor
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
        </a>

        <!-- Kartu 2: Catatan -->
        <a href="{{ route('catatan.index') }}" class="quick-card">
            <span class="quick-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 5h16M4 10h11M4 15h7"/>
                    <path d="m15 18 4-4 2 2-4 4-3 1 1-3Z"/>
                </svg>
            </span>
            <h3>Tulis Catatan Aman</h3>
            <p>Simpan kronologi waktu, bukti foto, dan curahan hati tanpa terlacak browser, terenkripsi total.</p>
            <span class="quick-card-footer">
                Buka Brankas Catatan
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
        </a>

        <!-- Kartu 3: Whisper Wall -->
        <a href="{{ route('whisper-wall.index') }}" class="quick-card">
            <span class="quick-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>
                    <path d="M8 12h8M12 8v8"/>
                </svg>
            </span>
            <h3>Whisper Wall</h3>
            <p>Kirim dan baca kata-kata penguatan sesama penyintas secara anonim untuk saling menyalakan harapan.</p>
            <span class="quick-card-footer">
                Whisper Wall
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
        </a>
    </div>
</section>