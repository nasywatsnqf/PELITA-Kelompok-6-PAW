<?php 

namespace App\Support;

use App\Models\DailyNote; 

class NoteLock 
{
    public const OPEN_SECONDS = 600; //buka selama 10 menit
    public const MAX_ATTEMPTS = 5;
    public const DECAY_SECONDS = 300; 

    public static function canView(DailyNote $note): bool
    {
        return ! $note->is_locked || self::remaining($note) > 0;
    }

    public static function remaining(DailyNote $note): int
    {
        $until = session('note_unlocked', [])[$note->id] ?? 0;

        return max(0, $until - time());
    }

    public static function open(DailyNote $note): void
    {
        $all = session('note_unlocked', []);
        $all[$note->id] = time() + self::OPEN_SECONDS;
        session(['note_unlocked' => $all]);
    }

    public static function close(DailyNote $note): void
    {
        $all = session('note_unlocked', []);
        unset($all[$note->id]);
        session(['note_unlocked' => $all]);
    }

    public static function closeAll(): void
    {
        session()->forget('note_unlocked');
    }

    public static function anyOpen(): bool 
    {
        foreach (session('note_unlocked', []) as $until) {
            if ($until > time()) {
                return true; 
            }
        }
        return false; 
    }

    public static function throttleKey(DailyNote $note): string
    {
        return 'note-pin:'.auth()->id().':'.$note->id;
    }
}