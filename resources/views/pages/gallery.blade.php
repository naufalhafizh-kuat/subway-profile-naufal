@extends('layouts.app')

@section('content')
<div class="bg-subway-green text-white py-5 mb-4 shadow">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Galeri</h1>
        <p class="lead text-subway-yellow">Momen dan sajian Subway.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        @forelse($galleries as $g)
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset($g->image) }}" class="card-img-top" alt="{{ $g->title }}" loading="lazy" style="height:200px;object-fit:cover;">
                    <div class="card-body">
                        <h6 class="fw-bold text-subway-green mb-1">{{ $g->title }}</h6>
                        @if($g->caption)<small class="text-muted">{{ $g->caption }}</small>@endif
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada foto.</p>
        @endforelse
    </div>
</div>
@endsection
