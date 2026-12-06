@extends('layouts.app')

@section('title', 'Tambah Portofolio')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 820px;">
    <h1 class="font-display fw-bold mb-4" style="color: var(--mua-espresso);">Tambah Portofolio</h1>
    <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Judul Look / Pelatihan</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category') }}" required>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Fokus Crop Foto</label>
                <select name="focus_position" class="form-select">
                    <option value="50% 20%">Atas / Wajah &amp; Hijab (50% 20%)</option>
                    <option value="50% 25%" selected>Standar Portrait (50% 25%)</option>
                    <option value="50% 50%">Tengah (50% 50%)</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar</label>
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror" required>
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedCreate">
                    <label class="form-check-label" for="isFeaturedCreate">Tampilkan sebagai look unggulan</label>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn rounded-pill px-4 text-white fw-semibold" style="background: var(--mua-rose);">Simpan</button>
        </div>
    </form>
</div>
@endsection