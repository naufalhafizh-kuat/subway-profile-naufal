@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="text-subway-green fw-bold mb-3">Tentang {{ $profile->name }}</h2>
            <div style="white-space: pre-line;">{{ $profile->about }}</div>
        </div>
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=600&auto=format&fit=crop" class="img-fluid rounded shadow" alt="Subway Restaurant">
        </div>
    </div>
</div>
@endsection
