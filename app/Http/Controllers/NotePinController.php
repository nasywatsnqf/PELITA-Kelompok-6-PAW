<?php

namespace App\Http\Controllers;

use App\Models\DailyNote;
use App\Models\NotePin;
use App\Support\NoteLock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class NotePinController extends Controller
{
    public function unlock(Request $request, DailyNote $dailyNote) 
    {
        $this->authorizeOwner($dailyNote);
        $key = NoteLock::throttleKey($dailyNote);

        if (RateLimiter::tooManyAttempts($key, NoteLock::MAX_ATTEMPTS)) {
            return $this->pinError($dailyNote, 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.');
        }

        $pin = (string) $request->input('pin');
        if (! preg_match('/^\d{4}$/', $pin)) {
            return $this->pinError($dailyNote, 'Masukkan 4 angka PIN.');
        }

        $hash = $dailyNote->custom_pin_hash ?: NotePin::where('user_id', auth()->id())->value('pin_hash');
        if (! $hash) {
            return $this->pinError($dailyNote, 'Kamu belum punya PIN. Klik "Lupa PIN?" untuk membuatnya.');
        }

        if (! Hash::check($pin, $hash)) {
            RateLimiter::hit($key, NoteLock::DECAY_SECONDS);
            $left = RateLimiter::remaining($key, NoteLock::MAX_ATTEMPTS);

            return $this->pinError($dailyNote, $left > 0
                ? "PIN salah. Sisa {$left} percobaan."
                : 'PIN salah. Coba lagi beberapa menit lagi.');
        }

        RateLimiter::clear($key);
        NoteLock::open($dailyNote);

        return back()->with('success', 'Catatan dibuka selama 10 menit.');
    }

    public function lock(DailyNote $dailyNote)
    {
        $this->authorizeOwner($dailyNote);
        NoteLock::close($dailyNote);

        return back()->with('success', 'Catatan dikunci lagi.');
    }

    public function lockAll()
    {
        NoteLock::closeAll();

        return back()->with('success', 'Semua catatan dikunci lagi.');
    }

    // buat/reset pin pakai passw acc. Kalau pake pin khusus, yg direset pin khusus aja
    public function reset(Request $request)
    {
        $request->validateWithBag('pinReset', [
            'password' => ['required', 'string'],
            'pin'      => ['required', 'digits:4', 'confirmed'],
            'note_id'  => ['nullable', 'integer'],
        ], [
            'password.required' => 'Masukkan password akun kamu.',
            'pin.required'      => 'Buat PIN 4 angka.',
            'pin.digits'        => 'PIN harus 4 angka.',
            'pin.confirmed'     => 'Ulangi PIN harus sama.',
        ]);

        if (! Hash::check($request->input('password'), $request->user()->password)) {
            return back()
                ->withErrors(['password' => 'Password akun salah.'], 'pinReset')
                ->withInput($request->only('note_id'));
        }

        $note = $request->filled('note_id')
            ? DailyNote::where('user_id', auth()->id())->find($request->input('note_id'))
            : null;
        $hash = Hash::make($request->input('pin'));

        if ($note && $note->custom_pin_hash) {
            $note->update(['custom_pin_hash' => $hash]);
        } else {
            NotePin::updateOrCreate(['user_id' => auth()->id()], ['pin_hash' => $hash]);
        }

        if ($note) {
            RateLimiter::clear(NoteLock::throttleKey($note));
        }

        return back()
            ->with('success', 'PIN baru tersimpan. Sekarang buka catatanmu dengan PIN ini.')
            ->with('pin_note', $note?->id);
    }

    private function pinError(DailyNote $note, string $message)
    {
        return back()->withErrors(['pin' => $message], 'pin')->with('pin_note', $note->id);
    }

    private function authorizeOwner(DailyNote $note): void
    {
        abort_unless($note->user_id === auth()->id(), 403);
    }
}
