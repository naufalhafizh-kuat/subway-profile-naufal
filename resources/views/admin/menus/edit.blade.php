@extends('layouts.admin')
@section('title', 'Ubah Menu')

@section('content')
<h2 class="fw-bold mb-3">Ubah Menu</h2>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        @include('admin.menus._form')
    </form>
</div></div>
@endsection
