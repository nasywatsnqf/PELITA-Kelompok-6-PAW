<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class DailyNote extends Model
{
    protected $fillable = [
        'user_id', 'category', 'title', 'content', 'emotion', 'event_at', 
        'is_pinned', 'is_locked', 'custom_pin_hash','hide_from_history',
    ];

    protected $hidden = ['custom_pin_hash'];

    protected $casts = [
        'content'               => 'encrypted',
        'event_at'              => 'datetime',
        'is_pinned'             => 'boolean',
        'is_locked'             => 'boolean',
        'hide_from_history'     => 'boolean',
    ];

    public const EMOTIONS = [
        'gelisah' => 'Gelisah', 'netral' => 'Netral', 'kesal' => 'Kesal', 'senang' => 'Senang', 
    ];

    protected static function booted(): void
    {
        static::deleting(function (DailyNote $note) {
            foreach ($note->attachments as $file) {
                Storage::disk('local')->delete($file->path);
            }
        });
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(NoteAttachment::class);
    }

    public function getPlainContentAttribute(): string 
    {
        $html = str_ireplace(['<br>', '</li>', '</p>', '</div>'], ' ', $this->content);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/', ' ', str_replace("\u{00A0}", ' ', $text)));
    }

}
