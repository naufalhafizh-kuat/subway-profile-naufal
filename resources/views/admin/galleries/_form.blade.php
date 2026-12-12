<div class="mb-3">
    <label class="form-label">Judul Foto</label>
    <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
    <input type="text" name="caption" value="{{ old('caption', $gallery->caption ?? '') }}" class="form-control @error('caption') is-invalid @enderror">
    @error('caption')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label class="form-label">Gambar @isset($gallery)<small class="text-muted">(kosongkan jika tidak diganti)</small>@endisset</label>
    @isset($gallery)
        <div class="mb-2"><img src="{{ asset($gallery->image) }}" class="thumb" alt="{{ $gallery->title }}"></div>
    @endisset
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">Format JPG/PNG/WEBP, maksimal 4 MB.</div>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<button class="btn btn-subway">Simpan</button>
<a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
