<article class="card dummy">
    <div class="card-head">
        <span class="hash"><i class="bi bi-hash"></i></span>
        <div class="who">
            <strong>{{ $d['name'] }}</strong>
            <small>{{ $d['time'] }}</small>
        </div>
    </div>

    <p class="card-body">{{ $d['content'] }}</p>

    <div class="card-actions">
        <button type="button" class="react react-demo">
            <i class="bi bi-heart"></i> Pelukan Hangat <span>{{ $d['hug'] }}</span>
        </button>
        <button type="button" class="react react-demo">
            <i class="bi bi-people"></i> Tinggalkan Semangat <span>{{ $d['support'] }}</span>
        </button>
    </div>
</article>