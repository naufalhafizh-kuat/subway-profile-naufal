@extends('layouts.admin')
@section('title', 'Tambah Menu')

@section('content')
<h2 class="fw-bold mb-3">Tambah Menu</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.menus._form')
    </form>
</div></div>
@endsection
