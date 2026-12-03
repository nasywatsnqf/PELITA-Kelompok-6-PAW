<article class="card {{ $mine ? 'mine' : '' }}"
        data-id="{{ $post->id }}"
        data-content="{{ $post->content }}"
        data-anon="{{ $post->is_anonymous ? 1 : 0 }}"
        data-update-url="{{ route('whisper-wall.update', $post->id) }}">
    <div class="card-head">
        <span class="hash"><i class="bi bi-hash"></i></span>
        <div class="who">
            <strong>{{ $post->is_anonymous ? 'Anonim #' . $post->id : ($post->user->name ?? 'Pengguna') }}</strong>
            <small>{{ $post->created_at->diffForHumans() }}</small>
        </div>

        @if ($mine)
            <span class="mine-tag">Ceritamu</span>
            <div class="card-tools">
                <button type="button" class="tool-btn btn-edit" title="Edit"><i class="bi bi-pencil"></i></button>
                <form method="POST" action="{{ route('whisper-wall.destroy', $post->id) }}"
                        onsubmit="return confirm('Hapus cerita ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tool-btn" title="Hapus"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        @endif
    </div>

    <p class="card-body">{{ $post->content }}</p>

    <div class="card-actions">
        <button type="button" class="react" data-url="{{ route('whisper-wall.react', [$post->id, 'hug']) }}">
            <i class="bi bi-heart"></i> Pelukan Hangat <span>{{ $post->hug_count }}</span>
        </button>
        <button type="button" class="react" data-url="{{ route('whisper-wall.react', [$post->id, 'support']) }}">
            <i class="bi bi-people"></i> Tinggalkan Semangat <span>{{ $post->support_count }}</span>
        </button>
    </div>
</article>