<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteAttachment extends Model
{
    protected $fillable = ['daily_note_id', 'user_id', 'original_name', 'path', 'mime', 'size'];

    protected $hidden = ['path'];

    public function note(): BelongsTo
    {
        return $this->belongsTo(DailyNote::class, 'daily_note_id');
    }

    public function getSizeLabelAttribute(): string
    {
        return $this->size >= 1048576
            ? number_format($this->size / 1048576, 1, ',', '.').' MB'
            : max(1, (int) round($this->size / 1024)).' KB';
    }
}