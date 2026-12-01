@php
    $pinNote   = session('pin_note');
    $resetOpen = $errors->getBag('pinReset')->any();
    $pinErr    = $errors->getBag('pin')->first('pin');
@endphp

<dialog id="pinDialog" class="dlg" data-open="{{ $pinNote && ! $resetOpen ? 1 : 0 }}">
    <form method="POST" id="pinForm" action="{{ $pinNote ? route('catatan.unlock', $pinNote) : '' }}">
        @csrf
        <div class="dlg-head">
            <svg><use href="#i-lock"/></svg>
            <h3>Masukkan PIN</h3>
            <p class="sm" id="pinTitle">Catatan ini dikunci dengan PIN yang sudah kamu masukkan.</p>
        </div>
        <input type="hidden" name="pin" id="pinHidden">
        <div class="pin-boxes" id="pinBoxes">
            <input type="password" inputmode="numeric" maxlength="1" autocomplete="off" aria-label="Angka 1">
            <input type="password" inputmode="numeric" maxlength="1" autocomplete="off" aria-label="Angka 2">
            <input type="password" inputmode="numeric" maxlength="1" autocomplete="off" aria-label="Angka 3">
            <input type="password" inputmode="numeric" maxlength="1" autocomplete="off" aria-label="Angka 4">
        </div>
        <p class="pin-err" id="pinErr" role="alert">{{ $pinErr }}</p>
        <div class="acts">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn pri">Buka catatan</button>
        </div>
        <button type="button" class="lk" id="forgotBtn">Lupa PIN?</button>
    </form>
</dialog>

<dialog id="resetDialog" class="dlg" data-open="{{ $resetOpen ? 1 : 0 }}">
    <form method="POST" action="{{ route('catatan.pin-reset') }}">
        @csrf
        <input type="hidden" name="note_id" id="resetNote" value="{{ old('note_id', $pinNote) }}">
        <div class="dlg-head">
            <h3>Buat atau reset PIN</h3>
            <p class="sm">Masukkan password akunmu untuk membuat PIN baru. Isi catatanmu tidak akan berubah.</p>
        </div>
        @if ($resetOpen)
            <div class="alert err" role="alert" style="margin-top:12px">
                <ul>@foreach ($errors->getBag('pinReset')->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        <label class="fld">Password akun
            <input type="password" name="password" autocomplete="current-password">
        </label>
        <label class="fld">PIN baru (4 angka)
            <input type="password" name="pin" inputmode="numeric" maxlength="4" autocomplete="new-password">
        </label>
        <label class="fld">Ulangi PIN baru
            <input type="password" name="pin_confirmation" inputmode="numeric" maxlength="4" autocomplete="new-password">
        </label>
        <div class="acts" style="margin-top:18px">
            <button type="button" class="btn sec" data-close>Batal</button>
            <button type="submit" class="btn pri">Simpan PIN</button>
        </div>
    </form>
</dialog>