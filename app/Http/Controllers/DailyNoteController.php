<?php

namespace App\Http\Controllers;

use App\Models\DailyNote;
use App\Models\NotePin;
use App\Support\NoteLock;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DailyNoteController extends Controller
{
    private const MAX_FILES_PER_NOTE = 10;

    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');
        $q = trim((string) $request->query('q', ''));
        $mine = fn () => DailyNote::where('user_id', auth()->id());

        $counts = [
            'all'       => $mine()->count(),
            'kronologi' => $mine()->where('category', 'kronologi')->count(),
            'curahan'   => $mine()->where('category', 'curahan')->count(),
            'pinned'    => $mine()->where('is_pinned', true)->count(),
        ];

        $notes = $mine()->with('attachments')
            ->when(in_array($filter, ['kronologi', 'curahan']), fn ($qb) => $qb->where('category', $filter))
            ->when($filter === 'pinned', fn ($qb) => $qb->where('is_pinned', true))
            ->when($filter === 'kronologi',
                fn ($qb) => $qb->orderBy('event_at'),
                fn ($qb) => $qb->orderByDesc('is_pinned')->orderByDesc('event_at'))
            ->get();

        // Pencarian di PHP karena isi terenkripsi. Catatan terkunci hanya dicari lewat judul.
        if ($q !== '') {
            $needle = mb_strtolower($q);
            $notes = $notes->filter(function ($n) use ($needle) {
                $haystack = $n->title.' '.(NoteLock::canView($n) ? $n->plain_content : '');

                return str_contains(mb_strtolower($haystack), $needle);
            })->values();
        }

        $latest = $mine()->latest('updated_at')->first()?->updated_at;

        return view('daily-notes.index', compact('notes', 'counts', 'filter', 'q', 'latest'));
    }

    public function store(Request $request)
    {
        $note = DailyNote::create($this->validated($request) + ['user_id' => auth()->id()]);
        $this->saveAttachments($request, $note);

        return redirect()->route('catatan.index')->with('success', 'Catatan tersimpan ke Brankas Aman.');
    }

    public function edit(DailyNote $dailyNote)
    {
        $this->authorizeOwner($dailyNote);
        $this->ensureOpen($dailyNote);

        return view('daily-notes.edit', ['note' => $dailyNote]);
    }

    public function update(Request $request, DailyNote $dailyNote)
    {
        $this->authorizeOwner($dailyNote);
        $this->ensureOpen($dailyNote);
        $dailyNote->update($this->validated($request, $dailyNote));
        $this->syncAttachments($request, $dailyNote);

        return redirect()->route('catatan.index')->with('success', 'Catatan diperbarui.');
    }

    public function destroy(DailyNote $dailyNote)
    {
        $this->authorizeOwner($dailyNote);
        $this->ensureOpen($dailyNote);
        $dailyNote->delete();

        return redirect()->route('catatan.index')->with('success', 'Catatan dihapus.');
    }

    public function togglePin(DailyNote $dailyNote)
    {
        $this->authorizeOwner($dailyNote);
        $dailyNote->update(['is_pinned' => ! $dailyNote->is_pinned]);

        return back();
    }

    private function authorizeOwner(DailyNote $note): void
    {
        abort_unless($note->user_id === auth()->id(), 403);
    }

    // Catatan terkunci harus dibuka dengan PIN dulu sebelum diubah
    private function ensureOpen(DailyNote $note): void
    {
        if (! NoteLock::canView($note)) {
            throw new HttpResponseException(
                redirect()->route('catatan.index')
                    ->with('error', 'Buka catatan dengan PIN dulu.')
                    ->with('pin_note', $note->id)
            );
        }
    }

    private function validated(Request $request, ?DailyNote $note = null): array
    {
        $request->merge(['content' => $this->clean((string) $request->input('content'))]);

        $locked = $request->boolean('is_locked');
        $mode = $request->input('pin_mode') === 'custom' ? 'custom' : 'main';
        $hasMain = NotePin::where('user_id', auth()->id())->exists();
        $keepCustom = $mode === 'custom' && $note?->custom_pin_hash && ! $request->filled('pin');
        $needsPin = $locked && ($mode === 'custom' ? ! $keepCustom : ! $hasMain);

        $rules = [
            'category'      => ['required', 'in:kronologi,curahan'],
            'title'         => ['required', 'string', 'max:150'],
            'content'       => ['required', 'string'],
            'emotion'       => ['nullable', Rule::in(array_keys(DailyNote::EMOTIONS))],
            'event_date'    => ['required', 'date'],
            'event_time'    => ['required', 'date_format:H:i'],
            'attachments'   => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,txt,mp3,m4a,wav,mp4'],
        ];
        if ($needsPin) {
            $rules['pin'] = ['required', 'digits:4', 'confirmed'];
        }

        $data = $request->validate($rules, [
            'title.required'           => 'Judul catatan wajib diisi.',
            'content.required'         => 'Detail catatan wajib diisi.',
            'pin.required'             => 'Buat PIN 4 angka dulu.',
            'pin.digits'               => 'PIN harus 4 angka.',
            'pin.confirmed'            => 'Ulangi PIN harus sama dengan PIN di atas.',
            'attachments.max'          => 'Maksimal 5 berkas sekali unggah.',
            'attachments.*.max'        => 'Ukuran tiap berkas maksimal 5 MB.',
            'attachments.*.mimes'      => 'Jenis berkas tidak didukung. Boleh: foto, PDF, Word, teks, audio, atau mp4.',
            'attachments.*.uploaded'   => 'Berkas gagal diunggah. Cek batas ukuran upload di pengaturan PHP.',
        ]);

        $this->ensureFileLimit($request, $note);

        $customHash = null;
        if ($locked && $mode === 'custom') {
            $customHash = $keepCustom ? $note->custom_pin_hash : Hash::make($request->input('pin'));
        } elseif ($locked && ! $hasMain) {
            NotePin::create(['user_id' => auth()->id(), 'pin_hash' => Hash::make($request->input('pin'))]);
        }

        return [
            'category'          => $data['category'],
            'title'             => $data['title'],
            'content'           => $data['content'],
            'emotion'           => $data['emotion'] ?? null,
            'event_at'          => Carbon::parse($data['event_date'].' '.$data['event_time']),
            'is_locked'         => $locked,
            'custom_pin_hash'   => $customHash,
            'hide_from_history' => $request->boolean('hide_from_history'),
        ];
    }

    private function ensureFileLimit(Request $request, ?DailyNote $note): void
    {
        $removed  = array_map('intval', (array) $request->input('remove_attachments', []));
        $existing = $note ? $note->attachments()->whereNotIn('id', $removed)->count() : 0;
        $incoming = count(array_filter((array) $request->file('attachments', [])));

        if ($existing + $incoming > self::MAX_FILES_PER_NOTE) {
            throw ValidationException::withMessages([
                'attachments' => 'Maksimal '.self::MAX_FILES_PER_NOTE.' berkas per catatan.',
            ]);
        }
    }

    // Berkas dienkripsi sebelum disimpan di storage/app/private
    private function saveAttachments(Request $request, DailyNote $note): void
    {
        foreach (array_filter((array) $request->file('attachments', [])) as $file) {
            $mime = $file->getMimeType() ?: 'application/octet-stream';
            $size = $file->getSize();
            $path = 'note-attachments/'.auth()->id().'/'.Str::random(40);

            Storage::disk('local')->put($path, Crypt::encryptString(file_get_contents($file->getRealPath())));

            $note->attachments()->create([
                'user_id'       => auth()->id(),
                'original_name' => Str::limit($file->getClientOriginalName(), 150, ''),
                'path'          => $path,
                'mime'          => $mime,
                'size'          => $size,
            ]);
        }
    }

    private function syncAttachments(Request $request, DailyNote $note): void
    {
        $remove = array_map('intval', (array) $request->input('remove_attachments', []));
        if ($remove) {
            $note->attachments()->whereIn('id', $remove)->get()->each(function ($file) {
                Storage::disk('local')->delete($file->path);
                $file->delete();
            });
        }

        $this->saveAttachments($request, $note);
    }

    // Editor mengirim HTML. Sisakan tag aman saja dan buang semua atributnya (anti-XSS).
    private function clean(string $html): string
    {
        if (trim(strip_tags($html)) === '') {
            return '';
        }

        $html = strip_tags($html, '<b><strong><i><em><ul><ol><li><br><p><div>');

        return preg_replace('/<(b|strong|i|em|ul|ol|li|br|p|div)\b[^>]*>/i', '<$1>', $html);
    }
}