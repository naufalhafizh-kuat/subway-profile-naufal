@extends('layouts.app')

@section('content')
<div class="bg-subway-green text-white py-5">
    <div class="container text-center py-5">
        <h1 class="display-3 fw-bold">{{ strtoupper($profile->tagline) }}</h1>
        <p class="fs-4 mb-4 text-subway-yellow">Sandwich segar dengan bahan-bahan kualitas terbaik.</p>
        <a href="{{ route('menu') }}" class="btn btn-subway btn-lg">Lihat Menu Sekarang</a>
    </div>
</div>

<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-white shadow-sm rounded">
                <h3 class="text-subway-green fw-bold">Roti Segar</h3>
                <p>Dipanggang langsung di restoran setiap hari untuk menjaga kualitas terbaik.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-white shadow-sm rounded">
                <h3 class="text-subway-green fw-bold">Sayuran Segar</h3>
                <p>Pilihan sayuran yang dipotong segar setiap pagi demi nutrisi maksimal.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-white shadow-sm rounded">
                <h3 class="text-subway-green fw-bold">Pilihan Racikan</h3>
                <p>Bebas menentukan kombinasi roti, daging, keju, dan saus favorit Anda.</p>
            </div>
        </div>
    </div>
</div>

@if($articles->count())
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-subway-green fw-bold mb-0">Berita Terbaru</h2>
        <a href="{{ route('articles') }}">Lihat semua &rarr;</a>
    </div>
    <div class="row g-4">
        @foreach($articles as $a)
            @include('pages._article-card', ['a' => $a])
        @endforeach
    </div>
</div>
@endif
@endsection
