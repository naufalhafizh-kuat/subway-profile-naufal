<div class="col-md-6 col-lg-4">
    <div class="card h-100 shadow-sm border-0 overflow-hidden">
        @if($a->image)
            <img src="{{ asset($a->image) }}" class="card-img-top" alt="{{ $a->title }}" style="height:200px;object-fit:cover;">
        @else
            <div class="bg-subway-yellow d-flex align-items-center justify-content-center" style="height:200px;">
                <span class="fw-bold">SUBWAY</span>
            </div>
        @endif
        <div class="card-body d-flex flex-column">
            <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
            <h5 class="card-title fw-bold text-subway-green mt-1">{{ $a->title }}</h5>
            <p class="card-text text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($a->content, 110) }}</p>
            <a href="{{ route('articles.show', $a->slug) }}" class="btn btn-subway btn-sm align-self-start">Baca selengkapnya</a>
        </div>
    </div>
</div>
