@extends('layouts.app')

@section('content')
<div class="bg-subway-green text-white py-5 mb-4 shadow">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Berita &amp; Artikel</h1>
        <p class="lead text-subway-yellow">Informasi terbaru seputar Subway.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        @forelse($articles as $a)
            @include('pages._article-card', ['a' => $a])
        @empty
            <p class="text-center text-muted">Belum ada artikel.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $articles->links() }}</div>
</div>
@endsection
