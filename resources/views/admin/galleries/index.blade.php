@extends('layouts.admin')
@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Galeri</h2>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-subway">+ Tambah Foto</a>
</div>

<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Foto</th><th>Judul</th><th>Keterangan</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($galleries as $i => $g)
            <tr>
                <td>{{ $galleries->firstItem() + $i }}</td>
                <td><img src="{{ asset($g->image) }}" class="thumb" loading="lazy" alt="{{ $g->title }}"></td>
                <td class="fw-semibold">{{ $g->title }}</td>
                <td>{{ $g->caption ?? '-' }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form action="{{ route('admin.galleries.destroy', $g) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $galleries->links() }}</div>
@endsection
