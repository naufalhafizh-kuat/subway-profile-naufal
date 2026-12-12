@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="text-subway-green fw-bold mb-4 text-center">Hubungi Kami</h2>

                <div class="mb-3">
                    <h6 class="fw-bold">Alamat</h6>
                    <p class="mb-0">{{ $profile->address }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="fw-bold">Jam Operasional</h6>
                    <p class="mb-0">{{ $profile->operating_hours }}</p>
                </div>
                <div class="mb-3">
                    <h6 class="fw-bold">Telepon</h6>
                    <p class="mb-0">{{ $profile->phone }}</p>
                </div>
                <div class="mb-0">
                    <h6 class="fw-bold">Email</h6>
                    <p class="mb-0">{{ $profile->email }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
