@php
    $timeline = $timeline ?? false;
    $open  = \App\Support\NoteLock::canView($n);
    $plain = $open ? $n->plain_content : '';
    $long  = $open && mb_strlen($plain) > 180;
    $left  = \App\Support\NoteLock::remaining($n);
@endphp
<article class="card note {{ $timeline ? 'tl-card' : '' }}">
    <div class="top">
        <span class="badge">
            <svg><use href="#i-{{ $n->category === 'kronologi' ? 'clock' : 'heart' }}"/></svg>
            {{ $n->category === 'kronologi' ? 'Kronologi Kejadian' : 'Curahan Hati' }}
        </span>
        @unless ($timeline)
            <span>{{ $n->event_at->translatedFormat('d M Y') }} • {{ $n->event_at->format('H:i') }} WIB</span>
        @endunless
    </div>
    <h3>{{ $n->title }}</h3>

    @if (! $open)
        <div class="ghost" aria-hidden="true"><span style="width:92%"></span><span style="width:68%"></span></div>
    @elseif ($long)
        <p class="snip clamp">{{ $plain }}</p>
        <div class="full" hidden>{!! $n->content !!}</div>
        <button type="button" class="more" data-more>Baca selengkapnya</button>
    @else
        <p>{{ $plain }}</p>
    @endif

    @if ($n->emotion)
        <div class="cond"><svg><use href="#i-emo-{{ $n->emotion }}"/></svg>Kondisi: {{ \App\Models\DailyNote::EMOTIONS[$n->emotion] ?? $n->emotion }}</div>
    @endif

        @if ($n->attachments->isNotEmpty())
        @if ($open)
            <div class="att">
                @foreach ($n->attachments as $f)
                    <a class="fchip" href="{{ route('catatan.attachment', $f) }}" target="_blank" rel="noopener">
                        <svg><use href="#i-clip"/></svg><span class="fname">{{ $f->original_name }}</span><span class="sm">{{ $f->size_label }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="cond"><svg><use href="#i-clip"/></svg>{{ $n->attachments->count() }} lampiran (terkunci)</div>
        @endif
    @endif

    <div class="bar">
        <div>
            @if ($n->is_locked)
                @if ($open)
                    <span class="lockst"><svg><use href="#i-unlock"/></svg>Terbuka • <span data-countdown="{{ $left }}">{{ gmdate('i:s', $left) }}</span></span>
                    <form class="inline" method="POST" action="{{ route('catatan.lock', $n) }}">
                        @csrf
                        <button type="submit"><svg><use href="#i-lock"/></svg>Kunci sekarang</button>
                    </form>
                @else
                    <button type="button" class="btn-open" data-unlock="{{ route('catatan.unlock', $n) }}" data-title="{{ $n->title }}" data-note="{{ $n->id }}">
                        <svg><use href="#i-lock"/></svg>Buka dengan PIN
                    </button>
                @endif
            @endif
            @if ($open)
                <a href="{{ route('catatan.edit', $n) }}" aria-label="Ubah"><svg><use href="#i-edit"/></svg></a>
            @endif
            <form class="inline" method="POST" action="{{ route('catatan.pin', $n) }}">
                @csrf @method('PATCH')
                <button type="submit" class="{{ $n->is_pinned ? 'on' : '' }}" aria-label="Sematkan">
                    <svg><use href="#i-pin"/></svg>{{ $n->is_pinned ? 'Tersemat' : '' }}
                </button>
            </form>
        </div>
        @if ($open)
            <form class="inline" method="POST" action="{{ route('catatan.destroy', $n) }}" onsubmit="return confirm('Hapus catatan ini?')">
                @csrf @method('DELETE')
                <button type="submit" aria-label="Hapus"><svg><use href="#i-trash"/></svg></button>
            </form>
        @endif
    </div>
</article>