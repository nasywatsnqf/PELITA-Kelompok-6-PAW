
<style>
    /* DASHBOARD BOTTOM */
    .db-bottom {
        width: 90%;
        max-width: 1100px;
        margin: 25px auto 50px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #702238;
    }

    .db-case-card {
        padding: 22px 20px 18px;
        background: #fff;
        border: 1px solid #eee9e9;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(0,0,0,.035);
        margin-bottom: 12px;
    }

    .db-case-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding-bottom: 15px;
        border-bottom: 1px solid #f1eded;
    }

    .db-eyebrow {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
        margin-bottom: 5px;
    }

    .db-case-header h3 {
        font-size: 15px;
        margin: 0;
    }

    .db-case-meta {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        font-size: 10px;
    }

    .db-ticket {
        background: #f9e8ec;
        padding: 6px 9px;
        border-radius: 4px;
        color: #702238;
    }

    .db-status {
        background: #fff0cc;
        color: #795015;
        padding: 6px 10px;
        border-radius: 20px;
        font-weight: 600;
    }

    .db-privacy {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        margin: 18px 0;
        border-radius: 7px;
        background: #fff2ce;
        color: #a34b4b;
        font-size: 11px;
        line-height: 1.6;
    }

    .db-privacy svg {
        flex-shrink: 0;
    }

    .db-timeline {
        position: relative;
        padding-left: 19px;
    }

    .db-timeline::before {
        content: "";
        position: absolute;
        top: 8px;
        bottom: 13px;
        left: 7px;
        width: 2px;
        background: #e5e8ed;
    }

    .db-timeline-item {
        position: relative;
        padding-bottom: 17px;
    }

    .db-timeline-dot {
        position: absolute;
        left: -19px;
        top: 2px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #e2e6f1;
        border: 3px solid #e2e6f1;
        z-index: 1;
    }

    .db-timeline-item.done .db-timeline-dot {
        background: #702238;
        border-color: #702238;
    }

    .db-timeline-item.active .db-timeline-dot {
        background: #fff;
        border: 4px solid #c34b66;
        box-shadow: 0 0 0 3px #f7dce3;
    }

    .db-timeline-title {
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 5px;
        line-height: 1.5;
    }

    .db-timeline-date {
        font-size: 9px;
        font-weight: 400;
        color: #a65b67;
        margin-left: 5px;
    }

    .db-timeline-text {
        color: #b34a5e;
        font-size: 11px;
        line-height: 1.6;
    }

    .db-timeline-item.pending .db-timeline-title,
    .db-timeline-item.pending .db-timeline-text {
        color: #bd929c;
    }

    .db-history-link {
        display: inline-block;
        margin-top: 2px;
        padding: 7px 13px;
        color: #a13d58;
        border: 1px solid #d8cbd0;
        border-radius: 6px;
        text-decoration: none;
        font-size: 10px;
        background: white;
    }

    .db-history-link:hover {
        background: #fff5f5;
    }

    /* WHISPER WALL */
    .db-whisper-section {
        position: relative;
        margin-top: 14px;
    }

    .db-whisper-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .db-whisper-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 17px;
        border-radius: 25px;
        background: #702238;
        color: white;
        font-size: 11px;
        font-weight: 600;
        box-shadow: 0 0 0 3px #f3e5e5;
    }

    /* Tombol panah kiri dan kanan */
    .db-whisper-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .db-whisper-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid #f0e5e5;
        border-radius: 50%;
        background: white;
        color: #702238;
        font-size: 22px;
        cursor: pointer;
        transition: .2s ease;
    }

    .db-whisper-arrow:hover {
        background: #702238;
        color: white;
        transform: scale(1.08);
    }

    /* Area kartu Whisper Wall */
    .db-whisper-track {
    display: flex;
    gap: 18px;
    overflow-x: auto;
    scroll-behavior: auto;
    scroll-snap-type: none;
    padding: 3px 2px 15px;
    scrollbar-width: none;
    -ms-overflow-style: none;
    }

    .db-whisper-track::-webkit-scrollbar {
        display: none;
    }

    .db-whisper-card {
        flex: 0 0 305px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        padding: 19px;
        min-height: 330px;
        background: white;
        border: 1px solid #f0e3e5;
        border-radius: 13px;
        box-shadow: 0 3px 10px rgba(0,0,0,.035);
        scroll-snap-align: start;
    }

    .db-whisper-card-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
    }

    .db-whisper-avatar {
        width: 27px;
        height: 27px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background: #fbf0e6;
        color: #ad5265;
        font-size: 13px;
        font-weight: 700;
    }

    .db-whisper-author {
        flex: 1;
        min-width: 0;
    }

    .db-whisper-author strong {
        display: block;
        font-size: 11px;
    }

    .db-whisper-author small {
        display: block;
        font-size: 9px;
        color: #9b858a;
        margin-top: 2px;
    }

    .db-whisper-content {
        color: #44383b;
        font-size: 12px;
        line-height: 1.75;
        flex: 1;
    }

    /* Tombol reaksi */
    .db-whisper-footer {
        border-top: 1px solid #f2eaea;
        padding-top: 12px;
        margin-top: 15px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
    }

    .db-whisper-stat {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: none;
        border-radius: 20px;
        background: #fbf0e6;
        color: #8b394e;
        font-family: inherit;
        font-size: 10px;
        cursor: pointer;
        transition: .2s ease;
    }

    .db-whisper-stat:hover {
        background: #f4dce2;
        transform: translateY(-2px);
    }

    .db-whisper-stat:active {
        transform: scale(.96);
    }

    .db-whisper-stat:focus-visible,
    .db-whisper-arrow:focus-visible {
        outline: 2px solid #702238;
        outline-offset: 3px;
    }

    @media (max-width: 650px) {
        .db-bottom {
            width: 92%;
        }

        .db-case-card {
            padding: 17px 14px;
        }

        .db-case-header {
            align-items: flex-start;
        }

        .db-whisper-card {
            flex-basis: 260px;
        }

        .db-timeline-date {
            display: block;
            margin: 2px 0 0;
        }
    }
</style>

<div class="db-bottom">

    <!-- STATUS PENANGANAN KASUS -->
    <section class="db-case-card">

        <div class="db-case-header">
            <div>
                <div class="db-eyebrow">KASUS BERJALAN</div>
                <h3>Status Penanganan Kasus</h3>
            </div>

            <div class="db-case-meta">
                <span class="db-ticket">Tiket: #PLT-9824X</span>
                <span class="db-status">Dalam Verifikasi Pendamping Hukum</span>
            </div>
        </div>

        <div class="db-privacy">
            <svg width="17" height="17" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
            <span>
                Informasi identitas pribadi pelapor tidak ditampilkan
                pada ringkasan status ini.
            </span>
        </div>

        <div class="db-timeline">

            <div class="db-timeline-item done">
                <div class="db-timeline-dot"></div>
                <div class="db-timeline-title">
                    Laporan Diterima Sistem
                    <span class="db-timeline-date">14 Okt 2025 • 10:24 WIB</span>
                </div>
                <p class="db-timeline-text">
                    Laporan berhasil diterima dan tercatat dalam sistem PELITA.
                </p>
            </div>

            <div class="db-timeline-item active">
                <div class="db-timeline-dot"></div>
                <div class="db-timeline-title">
                    Verifikasi Dokumen oleh Pendamping
                    <span class="db-timeline-date">Sedang Berjalan</span>
                </div>
                <p class="db-timeline-text">
                    Dokumen sedang ditinjau oleh pihak pendamping terkait.
                </p>
            </div>

            <div class="db-timeline-item pending">
                <div class="db-timeline-dot"></div>
                <div class="db-timeline-title">
                    Rekomendasi Tindak Lanjut
                </div>
                <p class="db-timeline-text">
                    Informasi tindak lanjut akan ditampilkan setelah proses
                    verifikasi selesai.
                </p>
            </div>

        </div>

        <a href="#" class="db-history-link">
            Lihat Rekam Kronologi
        </a>

    </section>


    <!-- WHISPER WALL -->
    <section class="db-whisper-section">

        <div class="db-whisper-header">
            <span class="db-whisper-label">
                ◷ Terbaru
            </span>

        <div class="db-whisper-controls">
            <!-- Tombol panah kiri -->
            <button type="button"
                    class="db-whisper-arrow"
                    data-whisper-direction="left"
                    aria-label="Lihat cerita sebelumnya">
                ‹
            </button>

            <!-- Tombol panah kanan -->
            <button type="button"
                    class="db-whisper-arrow"
                    data-whisper-direction="right"
                    aria-label="Lihat cerita berikutnya">
                ›
            </button>
        </div>
    </div>

        <div class="db-whisper-track">

            <!-- POSTINGAN 1 -->
            <article class="db-whisper-card">
                <div class="db-whisper-card-header">
                    <div class="db-whisper-avatar">#</div>
                    <div class="db-whisper-author">
                        <strong>Anonim #248</strong>
                        <small>15 menit yang lalu</small>
                    </div>
                </div>

                <p class="db-whisper-content">
                    Rasanya lelah sekali menghadapi hari yang panjang.
                    Kadang aku hanya ingin beristirahat sejenak dan
                    tidak memikirkan semua hal sekaligus. Semoga besok
                    terasa lebih ringan.
                </p>
                <div class="db-whisper-footer">
                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♡ Pelukan Hangat
                        <span class="db-whisper-count">42</span>
                    </button>

                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♧ Tinggalkan Semangat
                        <span class="db-whisper-count">18</span>
                    </button>
                </div>
            </article>


            <!-- POSTINGAN 2 -->
            <article class="db-whisper-card">
                <div class="db-whisper-card-header">
                    <div class="db-whisper-avatar">#</div>
                    <div class="db-whisper-author">
                        <strong>Anonim #247</strong>
                        <small>45 menit yang lalu</small>
                    </div>
                </div>

                <p class="db-whisper-content">
                    Hari ini aku sempat merasa gagal karena rencana
                    yang sudah disusun tidak berjalan sesuai harapan.
                    Tapi aku ingin mencoba lagi dan percaya bahwa
                    proses kecil tetap berarti.
                </p>

                <div class="db-whisper-footer">
                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♡ Pelukan Hangat
                        <span class="db-whisper-count">56</span>
                    </button>

                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♧ Tinggalkan Semangat
                        <span class="db-whisper-count">31</span>
                    </button>
                </div>
            </article>


            <!-- POSTINGAN 3 -->
            <article class="db-whisper-card">
                <div class="db-whisper-card-header">
                    <div class="db-whisper-avatar">#</div>
                    <div class="db-whisper-author">
                        <strong>Anonim #246</strong>
                        <small>2 jam yang lalu</small>
                    </div>
                </div>

                <p class="db-whisper-content">
                    Sudah lama aku berusaha menyesuaikan diri dengan
                    lingkungan baru. Tidak selalu mudah, tetapi aku
                    mulai belajar bahwa meminta bantuan bukan berarti
                    aku lemah.
                </p>

                <div class="db-whisper-footer">
                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♡ Pelukan Hangat
                        <span class="db-whisper-count">89</span>
                    </button>

                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♧ Tinggalkan Semangat
                        <span class="db-whisper-count">44</span>
                    </button>
                </div>
            </article>


            <!-- POSTINGAN 4 -->
            <article class="db-whisper-card">
                <div class="db-whisper-card-header">
                    <div class="db-whisper-avatar">#</div>
                    <div class="db-whisper-author">
                        <strong>Anonim #245</strong>
                        <small>3 jam yang lalu</small>
                    </div>
                </div>

                <p class="db-whisper-content">
                    Setiap orang punya waktu dan jalannya masing-masing.
                    Tidak apa-apa berjalan perlahan selama kita tetap
                    berusaha menjaga diri dan terus melangkah.
                </p>

                <div class="db-whisper-footer">
                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♡ Pelukan Hangat
                        <span class="db-whisper-count">34</span>
                    </button>

                    <button type="button" class="db-whisper-stat" data-whisper-action>
                        ♧ Tinggalkan Semangat
                        <span class="db-whisper-count">12</span>
                    </button>
                </div>
            </article>

        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const whisperSection = document.querySelector('.db-whisper-section');

    if (!whisperSection || whisperSection.dataset.initialized === 'true') {
        return;
    }

    whisperSection.dataset.initialized = 'true';

    const track = whisperSection.querySelector('.db-whisper-track');
    const arrows = whisperSection.querySelectorAll('[data-whisper-direction]');
    const originalCards = Array.from(track.querySelectorAll('.db-whisper-card'));

    if (originalCards.length === 0) return;

    // Gandakan kartu agar animasi dapat berjalan terus-menerus
    originalCards.forEach(function (card) {
        const clone = card.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');

        // Tombol pada kartu duplikat tidak menerima interaksi
        clone.querySelectorAll('button').forEach(function (button) {
            button.disabled = true;
        });

        track.appendChild(clone);
    });

    let animationFrame;
    let lastTime = 0;
    let position = 0;
    let isPaused = false;

    // Kecepatan gerakan dalam pixel per detik
    const speed = 18;

    function animate(timestamp) {

        if (!lastTime) {
            lastTime = timestamp;
        }

        const deltaTime = Math.min((timestamp - lastTime) / 1000, 0.05);
        lastTime = timestamp;

        if (!isPaused) {

            position += speed * deltaTime;

            // Kembali ke posisi awal setelah melewati satu putaran
            const loopWidth = track.scrollWidth / 2;

            if (position >= loopWidth) {
                position = 0;
            }

            track.scrollLeft = position;
        }

        animationFrame = requestAnimationFrame(animate);
    }

    function startAnimation() {
        if (animationFrame) {
            cancelAnimationFrame(animationFrame);
        }

        lastTime = 0;
        animationFrame = requestAnimationFrame(animate);
    }

    function pauseAnimation() {
        isPaused = true;
    }

    function resumeAnimation() {
        isPaused = false;
        lastTime = 0;
    }

    // Animasi berhenti sementara ketika kursor berada di area Whisper Wall
    whisperSection.addEventListener('mouseenter', pauseAnimation);
    whisperSection.addEventListener('mouseleave', resumeAnimation);

    // Berhenti sementara ketika pengguna berinteraksi dengan keyboard
    whisperSection.addEventListener('focusin', pauseAnimation);

    whisperSection.addEventListener('focusout', function (event) {
        if (!whisperSection.contains(event.relatedTarget)) {
            resumeAnimation();
        }
    });

    // Tombol panah kiri dan kanan
    arrows.forEach(function (arrow) {

        arrow.addEventListener('click', function () {

            pauseAnimation();

            const direction = arrow.dataset.whisperDirection;
            const distance = 320;

            if (direction === 'right') {
                position += distance;
            } else {
                position -= distance;
            }

            const loopWidth = track.scrollWidth / 2;

            position = ((position % loopWidth) + loopWidth) % loopWidth;

            track.scrollTo({
                left: position,
                behavior: 'smooth'
            });

            // Lanjutkan animasi setelah pengguna selesai menggunakan panah
            setTimeout(function () {
                resumeAnimation();
            }, 700);

        });

    });

    // Tombol Pelukan Hangat dan Tinggalkan Semangat
    const reactionButtons = whisperSection.querySelectorAll(
        '[data-whisper-action]'
    );

    reactionButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            const countElement = button.querySelector('.db-whisper-count');

            if (!countElement) return;

            const currentCount = parseInt(countElement.textContent, 10) || 0;

            countElement.textContent = currentCount + 1;

        });

    });

    // Hentikan animasi ketika tab browser tidak aktif
    document.addEventListener('visibilitychange', function () {

        if (document.hidden) {
            pauseAnimation();
        } else {
            resumeAnimation();
        }

    });

    // Mulai animasi
    startAnimation();

});
</script>