@extends('layouts.admin')
@section('title', 'Profil Perusahaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Profil Perusahaan</h2>
    @if($profile)
        <form action="{{ route('admin.profile.destroy') }}" method="POST" onsubmit="return confirm('Hapus profil perusahaan?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger btn-sm">Hapus Profil</button>
        </form>
    @endif
</div>

<div class="card border-0 shadow-sm"><div class="card-body">
    @if(! $profile)
        <div class="alert alert-info">Profil belum diisi. Isi form di bawah untuk membuat profil.</div>
    @endif
    <form action="{{ route('admin.profile.update') }}" method="POST" novalidate>
        @csrf @method('PUT')

        @php $fields = [
            'name' => 'Nama Perusahaan', 'tagline' => 'Tagline', 'address' => 'Alamat',
            'phone' => 'Telepon', 'email' => 'Email', 'operating_hours' => 'Jam Operasional',
        ]; @endphp

        @foreach($fields as $field => $label)
            <div class="mb-3">
                <label class="form-label">{{ $label }}</label>
                <input type="{{ $field === 'email' ? 'email' : 'text' }}" name="{{ $field }}"
                       value="{{ old($field, $profile->$field ?? '') }}"
                       class="form-control @error($field) is-invalid @enderror">
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach

        <div class="mb-3">
            <label class="form-label">Tentang Perusahaan</label>
            <textarea name="about" rows="6" class="form-control @error('about') is-invalid @enderror">{{ old('about', $profile->about ?? '') }}</textarea>
            @error('about')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-subway">Simpan</button>
    </form>
</div></div>
@endsection
