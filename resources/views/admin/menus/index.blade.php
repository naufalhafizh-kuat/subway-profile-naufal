@extends('layouts.admin')
@section('title', 'Menu / Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="fw-bold mb-0">Menu / Produk</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.menus.report') }}" target="_blank" class="btn btn-outline-success">Cetak Report PDF</a>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-subway">+ Tambah Menu</a>
    </div>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:380px">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kategori...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Kalori</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($menus as $i => $m)
            <tr>
                <td>{{ $menus->firstItem() + $i }}</td>
                <td><img src="{{ asset($m->image) }}" class="thumb" loading="lazy" alt="{{ $m->name }}"></td>
                <td class="fw-semibold">{{ $m->name }}</td>
                <td><span class="badge bg-warning text-dark">{{ $m->category }}</span></td>
                <td>Rp {{ number_format($m->price, 0, ',', '.') }}</td>
                <td>{{ $m->calories }} kcal</td>
                <td class="text-end">
                    <a href="{{ route('admin.menus.edit', $m) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form action="{{ route('admin.menus.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $menus->links() }}</div>
@endsection
