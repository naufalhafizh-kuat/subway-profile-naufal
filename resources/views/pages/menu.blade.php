@extends('layouts.app')

@section('content')
<div class="bg-subway-green text-white py-5 mb-4 shadow">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Pilihan Menu Subway</h1>
        <p class="lead text-subway-yellow">Dibuat segar setiap hari sesuai dengan selera Anda.</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        @foreach($menus as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 overflow-hidden">
                    <div class="position-relative">
                        <img src="{{ asset($item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 220px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 bg-subway-yellow text-dark fw-bold px-3 py-1 m-2 rounded-pill shadow-sm">
                            {{ $item->category }}
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-subway-green">{{ $item->name }}</h5>
                        <p class="card-text text-muted small flex-grow-1">{{ $item->description }}</p>
                        
                        <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-secondary d-block">Kalori: <strong>{{ $item->calories }} kcal</strong></small>
                                <span class="fs-5 fw-bold text-dark">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                            </div>
                            <button class="btn btn-subway btn-sm">Pesan</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection