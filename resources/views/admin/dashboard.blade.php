@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h2 class="fw-bold mb-4">Dashboard</h2>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted">Total Menu / Produk</div>
            <div class="display-5 fw-bold text-subway-green">{{ $totalMenus }}</div>
            <a href="{{ route('admin.menus.index') }}" class="small">Kelola menu &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted">Total Berita / Artikel</div>
            <div class="display-5 fw-bold text-subway-green">{{ $totalArticles }}</div>
            <a href="{{ route('admin.articles.index') }}" class="small">Kelola artikel &rarr;</a>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted">Total Foto Galeri</div>
            <div class="display-5 fw-bold text-subway-green">{{ $totalGalleries }}</div>
            <a href="{{ route('admin.galleries.index') }}" class="small">Kelola galeri &rarr;</a>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Menu Pengelolaan Sistem</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-success">Profil Perusahaan</a>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-success">Menu / Produk</a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-success">Berita / Artikel</a>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-success">Galeri</a>
            <a href="{{ route('admin.menus.report') }}" target="_blank" class="btn btn-subway">Cetak Report Menu (PDF)</a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h6 class="fw-bold">Menu Terbaru</h6>
            <ul class="list-group list-group-flush">
                @forelse($latestMenus as $m)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $m->name }}</span>
                        <span class="text-muted">Rp {{ number_format($m->price, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h6 class="fw-bold">Artikel Terbaru</h6>
            <ul class="list-group list-group-flush">
                @forelse($latestArticles as $a)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $a->title }}</span>
                        <span class="text-muted small">{{ $a->created_at->format('d M Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div></div>
    </div>
</div>
@endsection
