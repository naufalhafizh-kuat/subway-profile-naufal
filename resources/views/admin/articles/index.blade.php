@extends('layouts.admin')
@section('title', 'Berita / Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Berita / Artikel</h2>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-subway">+ Tambah Artikel</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:380px">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card border-0 shadow-sm"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr><th>#</th><th>Gambar</th><th>Judul</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse($articles as $i => $a)
            <tr>
                <td>{{ $articles->firstItem() + $i }}</td>
                <td>
                    @if($a->image)
                        <img src="{{ asset($a->image) }}" class="thumb" loading="lazy" alt="{{ $a->title }}">
                    @else
                        <span class="text-muted small">-</span>
                    @endif
                </td>
                <td class="fw-semibold">{{ $a->title }}</td>
                <td>
                    @if($a->is_published)
                        <span class="badge bg-success">Publish</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
                    @endif
                </td>
                <td>{{ $a->created_at->format('d M Y') }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $articles->links() }}</div>
@endsection
