@extends('layouts.app')

@section('content')
<div class="container my-5" style="max-width:820px">
    <a href="{{ route('articles') }}" class="small">&larr; Kembali ke berita</a>
    <h1 class="fw-bold text-subway-green mt-3">{{ $article->title }}</h1>
    <p class="text-muted">{{ $article->created_at->format('d F Y') }}</p>
    @if($article->image)
        <img src="{{ asset($article->image) }}" class="img-fluid rounded shadow-sm mb-4" alt="{{ $article->title }}">
    @endif
    <div style="white-space: pre-line;">{{ $article->content }}</div>
</div>
@endsection
