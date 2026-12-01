@extends('layouts.app')

@section('title', 'Whisper Wall')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/whisper-wall.css') }}">
@endpush

@section('content')
<section class="hero">
    <span class="badge"><i class="bi bi-flower1"></i> Tempat Teduh Bersuara</span>
    <h1>Whisper Wall</h1>
    <p class="lead">Ruang aman untuk membagikan cerita, pengalaman, keluh kesah, dan perasaanmu secara bebas.</p>
    <p class="sub">Di sini kita saling mendengar tanpa menghakimi, merangkul dalam keheningan, dan saling menguatkan langkah kecil hari ini.</p>
</section>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<section class="composer">
    <form method="POST" action="{{ route('whisper-wall.store') }}">
        @csrf
        <div class="composer-title">
            <span class="icon-circle"><i class="bi bi-pencil-square"></i></span>
            Tuliskan Ceritamu Hari Ini
        </div>

        <textarea name="content" rows="4"
            placeholder="Tuliskan apa yang sedang membebani pikiranmu atau ceritamu hari ini secara anonim...">{{ old('content') }}</textarea>
        @error('content') <small class="error">{{ $message }}</small> @enderror

        <div class="composer-footer">
            <label class="anon-toggle">
                <i class="bi bi-eye-slash"></i> Kirim Anonim
                <input type="checkbox" name="is_anonymous" value="1" @checked($errors->any() ? old('is_anonymous') : true)>
                <span class="switch"></span>
            </label>
            <button type="submit" class="btn-share">Bagikan Cerita <i class="bi bi-send"></i></button>
        </div>
    </form>
</section>

<section class="feed">
    <div class="feed-head">
        <span class="chip-active"><i class="bi bi-clock"></i> Terbaru</span>
        <div class="arrows">
            <button type="button" id="prev" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
            <button type="button" id="next" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
        </div>
    </div>

    <div class="carousel" id="carousel">
        @forelse ($posts as $post)
            <article class="card"
                    data-id="{{ $post->id }}"
                    data-content="{{ $post->content }}"
                    data-anon="{{ $post->is_anonymous ? 1 : 0 }}"
                    data-update-url="{{ route('whisper-wall.update', $post->id) }}">
                <div class="card-head">
                    <span class="hash"><i class="bi bi-hash"></i></span>
                    <div class="who">
                        <strong>{{ $post->is_anonymous ? 'Anonim #' . $post->id : ($post->user->name ?? 'Pengguna') }}</strong>
                        <small>{{ $post->created_at->diffForHumans() }}</small>
                    </div>

                    @auth
                        @if ($post->user_id === auth()->id())
                            <div class="card-tools">
                                <button type="button" class="tool-btn btn-edit" title="Edit"><i class="bi bi-pencil"></i></button>
                                <form method="POST" action="{{ route('whisper-wall.destroy', $post->id) }}"
                                        onsubmit="return confirm('Hapus cerita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tool-btn" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>

                <p class="card-body">{{ $post->content }}</p>

                <div class="card-actions">
                    <button type="button" class="react" data-url="{{ route('whisper-wall.react', [$post->id, 'hug']) }}">
                        <i class="bi bi-heart"></i> Pelukan Hangat <span>{{ $post->hug_count }}</span>
                    </button>
                    <button type="button" class="react" data-url="{{ route('whisper-wall.react', [$post->id, 'support']) }}">
                        <i class="bi bi-people"></i> Tinggalkan Semangat <span>{{ $post->support_count }}</span>
                    </button>
                </div>
            </article>
        @empty
            <p class="empty">Belum ada cerita. Jadilah yang pertama berbagi.</p>
        @endforelse
    </div>

    <p class="hint">Geser ke samping untuk menjelajahi cerita lainnya <i class="bi bi-hand-index-thumb"></i></p>
</section>

<p class="footer-note">Cerita baru selalu mengalir saat seseorang butuh ditenangkan. Napas sebentar, kamu tidak sendirian.</p>
<div class="modal" id="editModal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="editTitle">
        <div class="composer-title">
            <span class="icon-circle"><i class="bi bi-pencil-square"></i></span>
            <span id="editTitle">Edit Ceritamu</span>
        </div>

        <textarea id="editContent" rows="5"></textarea>
        <small class="error" id="editError"></small>

        <div class="modal-footer">
            <label class="anon-toggle">
                <i class="bi bi-eye-slash"></i> Kirim Anonim
                <input type="checkbox" id="editAnon">
                <span class="switch"></span>
            </label>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" id="editCancel">Batal</button>
                <button type="button" class="btn-share" id="editSave">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const carousel = document.getElementById('carousel');
    const SPEED = 35; // piksel per detik, ubah untuk lebih cepat atau lambat
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let loopWidth = 0, pos = 0, paused = false, resumeTimer, last = null;

    // Gandakan kartu agar putarannya mulus (hanya jika kartu melebihi lebar layar)
    function setupLoop() {
        carousel.querySelectorAll('.card.clone').forEach(c => c.remove());
        loopWidth = 0;

        const originals = carousel.querySelectorAll('.card');
        if (reduceMotion || originals.length === 0 || carousel.scrollWidth <= carousel.clientWidth) return;

        originals.forEach(card => {
            const copy = card.cloneNode(true);
            copy.classList.add('clone');
            carousel.appendChild(copy);
        });
        loopWidth = carousel.querySelector('.card.clone').offsetLeft - originals[0].offsetLeft;
    }

    function pauseFor(ms) {
        paused = true;
        clearTimeout(resumeTimer);
        resumeTimer = setTimeout(() => { pos = carousel.scrollLeft; paused = false; }, ms);
    }

    function tick(now) {
        if (last === null) last = now;
        const dt = Math.min(now - last, 50);
        last = now;

        if (loopWidth && !paused && document.getElementById('editModal').hidden) {
            pos += SPEED * dt / 1000;
            if (pos >= loopWidth) pos -= loopWidth;
            carousel.scrollLeft = pos;
        }
        requestAnimationFrame(tick);
    }

    // Panah
    document.getElementById('prev').onclick = () => { pauseFor(1500); carousel.scrollBy({ left: -420, behavior: 'smooth' }); };
    document.getElementById('next').onclick = () => { pauseFor(1500); carousel.scrollBy({ left: 420, behavior: 'smooth' }); };

    // Berhenti saat kursor di atas kartu atau layar disentuh
    carousel.addEventListener('mouseenter', () => { clearTimeout(resumeTimer); paused = true; });
    carousel.addEventListener('mouseleave', () => { pos = carousel.scrollLeft; paused = false; });
    carousel.addEventListener('touchstart', () => { clearTimeout(resumeTimer); paused = true; }, { passive: true });
    carousel.addEventListener('touchend', () => pauseFor(2000), { passive: true });

    // Reaksi (satu pendengar untuk semua kartu, termasuk salinan)
    carousel.addEventListener('click', async (e) => {
        const btn = e.target.closest('.react');
        if (!btn || btn.disabled) return;

        const same = carousel.querySelectorAll('.react[data-url="' + btn.dataset.url + '"]');
        same.forEach(b => b.disabled = true);

        const res = await fetch(btn.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        });

        if (res.ok) {
            const data = await res.json();
            same.forEach(b => { b.querySelector('span').textContent = data.count; b.classList.add('reacted'); });
        } else {
            same.forEach(b => b.disabled = false);
        }
    });

    window.addEventListener('load', () => { setupLoop(); requestAnimationFrame(tick); });
    window.addEventListener('resize', () => { setupLoop(); pos = 0; carousel.scrollLeft = 0; });
</script>

<script>
(function () {
    const carouselEl = document.getElementById('carousel');
    const modal      = document.getElementById('editModal');
    const contentEl  = document.getElementById('editContent');
    const anonEl     = document.getElementById('editAnon');
    const errorEl    = document.getElementById('editError');
    const saveBtn    = document.getElementById('editSave');
    let current = null;

    function openModal(card) {
        current = { id: card.dataset.id, url: card.dataset.updateUrl };
        contentEl.value = card.dataset.content;
        anonEl.checked = card.dataset.anon === '1';
        errorEl.textContent = '';
        modal.hidden = false;
        contentEl.focus();
    }

    function closeModal() {
        modal.hidden = true;
        current = null;
    }

    carouselEl.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-edit');
        if (btn) openModal(btn.closest('.card'));
    });

    document.getElementById('editCancel').onclick = closeModal;
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeModal(); });

    saveBtn.addEventListener('click', async () => {
        if (!current) return;
        saveBtn.disabled = true;
        errorEl.textContent = '';

        const res = await fetch(current.url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ content: contentEl.value, is_anonymous: anonEl.checked }),
        });
        saveBtn.disabled = false;

        if (res.ok) {
            const data = await res.json();
            document.querySelectorAll('.card[data-id="' + current.id + '"]').forEach(card => {
                card.dataset.content = data.content;
                card.dataset.anon = data.is_anonymous ? '1' : '0';
                card.querySelector('.card-body').textContent = data.content;
                card.querySelector('.who strong').textContent = data.display_name;
            });
            closeModal();
        } else if (res.status === 422) {
            const data = await res.json();
            errorEl.textContent = data.errors && data.errors.content ? data.errors.content[0] : 'Data tidak valid.';
        } else {
            errorEl.textContent = 'Terjadi kesalahan. Coba lagi.';
        }
    });
})();
</script>
@endpush