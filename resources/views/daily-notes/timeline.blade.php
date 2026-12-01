@extends('daily-notes.layout')
@section('title', 'Bukti Linimasa - Pelita')

@section('content')
@php
    $catLabel = ['kronologi' => 'Kronologi Kejadian', 'curahan' => 'Curahan Hati', 'semua' => 'Semua kategori'][$category];
    $range = ($from || $to)
        ? ($from ? $from->translatedFormat('d M Y') : 'awal'). ' - '.($to ? $to->translatedFormat('d M Y') : 'sekarang')
        : 'Semua tanggal';
@endphp

<div class="exp-bar">
    <form method="GET" action="{{ route('catatan.timeline') }}">
        <div>
            <label for="from">Dari tanggal</label>
            <input type="date" id="from" name="from" value="{{ $from?->format('Y-m-d') }}">
        </div>
        <div>
            <label for="to">Sampai tanggal</label>
            <input type="date" id="to" name="to" value="{{ $to?->format('Y-m-d') }}">
        </div>
        <div>
            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori">
                <option value="kronologi" @selected($category === 'kronologi')>Kronologi Kejadian</option>
                <option value="curahan" @selected($category === 'curahan')>Curahan Hati</option>
                <option value="semua" @selected($category === 'semua')>Semua kategori</option>
            </select>
        </div>
        <button type="submit" class="btn sec">Terapkan</button>
    </form>
    <div class="push">
        <a class="btn sec" href="{{ route('catatan.index') }}">Kembali</a>
        <button type="button" class="btn pri" onclick="window.print()"><svg><use href="#i-printer"/></svg>Cetak / Simpan sebagai PDF</button>
    </div>
</div>

<article class="paper">
    <div class="ph">
        <h1>Bukti Linimasa Kejadian</h1>
        <div class="mt">
            Pelita<br>
            Dibuat {{ now()->translatedFormat('d M Y, H.i') }} WIB<br>
            Atas nama: {{ auth()->user()->name }}
        </div>
    </div>

    <div class="sum">
        Rentang: {{ $range }} &nbsp;•&nbsp; Kategori: {{ $catLabel }}<br>
        <b>{{ $total }} catatan</b> disertakan, diurutkan dari kejadian paling awal.
        @if ($skipped > 0)
            <br>{{ $skipped }} catatan terkunci tidak disertakan (buka dengan PIN agar ikut dicetak).
        @endif
    </div>

    @forelse ($days as $items)
        <div class="day">{{ mb_strtoupper($items->first()->event_at->translatedFormat('l, d F Y')) }}</div>

        @foreach ($items as $n)
            <div class="it">
                <div class="tm">{{ $n->event_at->format('H.i') }}</div>
                <div class="dt"><i></i></div>
                <div>
                    <h4>{{ $n->title }}</h4>
                    <div class="body">{!! $n->content !!}</div>
                    <div class="mm">
                        @if ($n->emotion)
                            <span>Kondisi: {{ \App\Models\DailyNote::EMOTIONS[$n->emotion] ?? $n->emotion }}</span>
                        @endif
                        @if ($n->attachments->isNotEmpty())
                            <span>Lampiran: {{ $n->attachments->pluck('original_name')->implode(', ') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @empty
        <div class="empty">Tidak ada catatan yang bisa dicetak untuk pilihan ini.</div>
    @endforelse

    <div class="pf">Dokumen ini dibuat dari Catatan Aman Pelita.</div>
</article>
@endsection