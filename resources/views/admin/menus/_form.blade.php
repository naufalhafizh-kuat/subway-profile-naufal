@php $categories = ['Sandwich', 'Wrap', 'Salad', 'Minuman', 'Dessert']; @endphp

<div class="mb-3">
    <label class="form-label">Nama Menu</label>
    <input type="text" name="name" value="{{ old('name', $menu->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category" class="form-select @error('category') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach($categories as $c)
            <option value="{{ $c }}" @selected(old('category', $menu->category ?? '') === $c)>{{ $c }}</option>
        @endforeach
    </select>
    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $menu->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="price" min="0" step="1" value="{{ old('price', isset($menu) ? (int) $menu->price : '') }}" class="form-control @error('price') is-invalid @enderror">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Kalori (kcal)</label>
        <input type="number" name="calories" min="0" value="{{ old('calories', $menu->calories ?? '') }}" class="form-control @error('calories') is-invalid @enderror">
        @error('calories')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Gambar @isset($menu)<small class="text-muted">(kosongkan jika tidak diganti)</small>@endisset</label>
    @isset($menu)
        <div class="mb-2"><img src="{{ asset($menu->image) }}" class="thumb" alt="{{ $menu->name }}"></div>
    @endisset
    <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">Format JPG/PNG/WEBP, maksimal 4 MB.</div>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<button class="btn btn-subway">Simpan</button>
<a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
