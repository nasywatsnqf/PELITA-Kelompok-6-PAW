<?php

namespace App\Http\Controllers;

use App\Models\WhisperWall;
use Illuminate\Http\Request;
use App\Support\WhisperDummy;

class WhisperWallController extends Controller {
    public function index() {
        $userId = auth()->id();

        // Cerita sendiri (kosong kalau belum login)
        $myPosts = $userId
            ? WhisperWall::with('user')->where('user_id', $userId)->latest()->take(20)->get()
            : collect();

        // Cerita user lain (termasuk yang user_id-nya kosong)
        $otherPosts = WhisperWall::with('user')
            ->when($userId, fn ($q) => $q->where(
                fn ($w) => $w->whereNull('user_id')->orWhere('user_id', '!=', $userId)
            ))
            ->latest()->take(30)->get();

        $dummyPosts = collect(WhisperDummy::posts());

        return view('whisper-wall.index', compact('myPosts', 'otherPosts', 'dummyPosts'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'content' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'content.required' => 'Ceritamu belum ditulis.',
            'content.min'      => 'Cerita minimal 5 karakter.',
            'content.max'      => 'Cerita maksimal 1000 karakter.',
        ]);

        WhisperWall::create([
            'user_id'      => auth()->id(),
            'content'      => $validated['content'],
            'is_anonymous' => $request->boolean('is_anonymous'),
        ]);

        return redirect()->route('whisper-wall.index')
            ->with('success', 'Ceritamu sudah dibagikan.');
    }

    public function react(WhisperWall $whisperWall, string $type) {
        $column = match ($type) {
            'hug'     => 'hug_count',
            'support' => 'support_count',
            default   => abort(404),
        };

        $whisperWall->increment($column);

        return response()->json(['count' => $whisperWall->$column]);
    }

    public function destroy(WhisperWall $whisperWall) {
        abort_unless(auth()->check() && $whisperWall->user_id === auth()->id(), 403);

        $whisperWall->delete();

        return back()->with('success', 'Postingan berhasil dihapus.');
    }

    public function update(Request $request, WhisperWall $whisperWall)
{
    abort_unless(auth()->check() && $whisperWall->user_id === auth()->id(), 403);

    $validated = $request->validate([
        'content' => ['required', 'string', 'min:5', 'max:1000'],
    ], [
        'content.required' => 'Ceritamu belum ditulis.',
        'content.min'      => 'Cerita minimal 5 karakter.',
        'content.max'      => 'Cerita maksimal 1000 karakter.',
    ]);

    $whisperWall->update([
        'content'      => $validated['content'],
        'is_anonymous' => $request->boolean('is_anonymous'),
    ]);

    return response()->json([
        'content'      => $whisperWall->content,
        'is_anonymous' => $whisperWall->is_anonymous,
        'display_name' => $whisperWall->is_anonymous
            ? 'Anonim #' . $whisperWall->id
            : ($whisperWall->user->name ?? 'Pengguna'),
    ]);
    }
}