@extends('layouts.admin')
@section('title', 'Ubah Artikel')

@section('content')
<h2 class="fw-bold mb-3">Ubah Artikel</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.articles._form')
    </form>
</div></div>
@endsection
