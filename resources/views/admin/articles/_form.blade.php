<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Isi Artikel</label>
    <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar <small class="text-muted">(opsional{{ isset($article) ? ', kosongkan jika tidak diganti' : '' }})</small></label>
    @if(isset($article) && $article->image)
        <div class="mb-2"><img src="{{ asset($article->image) }}" class="thumb" alt="{{ $article->title }}"></div>
    @endif
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">Format JPG/PNG/WEBP, maksimal 4 MB.</div>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-check mb-4">
    <input type="hidden" name="is_published" value="0">
    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published"
           @checked(old('is_published', $article->is_published ?? true))>
    <label class="form-check-label" for="is_published">Tampilkan di website (publish)</label>
</div>

<button class="btn btn-subway">Simpan</button>
<a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
