<?php

namespace App\Http\Controllers;

use App\Models\NoteAttachment;
use App\Support\NoteLock;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\HeaderUtils;

class NoteAttachmentController extends Controller
{
    // Jenis yang aman ditampilkan di tab baru,yg lain diunduh.
    private const INLINE = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];

    public function show(NoteAttachment $attachment)
    {
        abort_unless($attachment->user_id === auth()->id(), 403);
        abort_unless(NoteLock::canView($attachment->note), 403, 'Buka catatan dengan PIN dulu.');

        $disk = Storage::disk('local');
        abort_unless($disk->exists($attachment->path), 404);

        $data   = Crypt::decryptString($disk->get($attachment->path));
        $inline = in_array($attachment->mime, self::INLINE, true);
        $safe   = preg_replace('/[^A-Za-z0-9._-]/', '_', Str::ascii($attachment->original_name));

        return response($data, 200, [
            'Content-Type'           => $attachment->mime,
            'Content-Length'         => strlen($data),
            'Content-Disposition'    => HeaderUtils::makeDisposition(
                $inline ? HeaderUtils::DISPOSITION_INLINE : HeaderUtils::DISPOSITION_ATTACHMENT,
                $attachment->original_name,
                $safe
            ),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control'          => 'private, no-store',
        ]);
    }
}