<?php

namespace App\Http\Controllers;

use App\Models\DailyNote;
use App\Support\NoteLock;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NoteExportController extends Controller
{
    public function timeline(Request $request)
    {
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));
        if ($from && $to && $to->lt($from)) {
            [$from, $to] = [$to, $from];
        }

        $category = in_array($request->query('kateguri'), ['curahan', 'semua'], true)
            ? $request->query('kategori')
            : 'kronologi';

        $all = DailyNote::where('user_id', auth()->id())
            ->with('attachments')
            ->when($category !== 'semua', fn ($q) => $q->where('category', $category))
            ->when($from, fn ($q) => $q->where('event_at', '>=', $from->copy()->startOfDay()))
            ->when($to, fn ($q) => $q->where('event_at', '<=', $to->copy()->endOfDay()))
            ->orderBy('event_at')
            ->get();

        $notes   = $all->filter(fn ($n) => NoteLock::canView($n))->values();
        $skipped = $all->count() - $notes->count();

        return view('daily-notes.timeline', [
            'days'     => $notes->groupBy(fn ($n) => $n->event_at->format('Y-m-d')),
            'total'    => $notes->count(),
            'skipped'  => $skipped,
            'from'     => $from,
            'to'       => $to,
            'category' => $category,
        ]);        
    }

private function date(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('!Y-m-d', $value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}