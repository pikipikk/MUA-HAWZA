@extends('layouts.app')

@section('title', 'Ubah Portofolio')

@section('content')
@php
    $titleVal = old('title', $portfolio->title ?? $portfolio->judul ?? '');
    $categoryVal = old('category', $portfolio->category ?? $portfolio->kategori ?? '');
    $descVal = old('description', $portfolio->description ?? $portfolio->deskripsi ?? '');
    $focusVal = old('focus_position', $portfolio->focus_position ?? '50% 20%');
    $featuredVal = old('is_featured', $portfolio->is_featured ?? false);

    $rawImage = $portfolio->image ?? $portfolio->photo ?? $portfolio->thumbnail ?? $portfolio->image_path ?? null;
    if (!empty($rawImage) && \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])) {
        $currentImg = $rawImage;
    } elseif (!empty($rawImage)) {
        $clean = ltrim($rawImage, '/');
        if (file_exists(public_path('storage/' . $clean))) {
            $currentImg = asset('storage/' . $clean);
        } elseif (file_exists(public_path($clean))) {
            $currentImg = asset($clean);
        } elseif (file_exists(public_path('images/' . $clean))) {
            $currentImg = asset('images/' . $clean);
        } else {
            $currentImg = asset('images/perpisahanSD.jpg');
        }
    } else {
        $currentImg = asset('images/perpisahanSD.jpg');
    }
@endphp

<div class="container py-4 py-lg-5" style="max-width: 820px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="small text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 1.5px;">Admin Studio</div>
            <h1 class="font-display fw-bold mb-0" style="color: var(--mua-espresso);">Ubah Portofolio</h1>
        </div>
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kembali</a>
    </div>

    <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Judul Look / Pelatihan</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ $titleVal }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
                       value="{{ $categoryVal }}" required>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Fokus Crop Foto</label>
                <select name="focus_position" class="form-select">
                    <option value="50% 20%" @selected($focusVal === '50% 20%')>Atas / Wajah &amp; Hijab (50% 20%)</option>
                    <option value="50% 25%" @selected($focusVal === '50% 25%')>Standar Portrait (50% 25%)</option>
                    <option value="50% 50%" @selected($focusVal === '50% 50%')>Tengah (50% 50%)</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: #fdf7f3; border: 1px solid rgba(59,42,42,.1);">
                    <img src="{{ $currentImg }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/perpisahanSD.jpg') }}';"
                         alt="{{ $titleVal }}"
                         class="rounded-3 object-fit-cover"
                         style="width: 68px; height: 68px; object-position: {{ $focusVal }};">
                    <div>
                        <div class="small fw-semibold">Foto Saat Ini</div>
                        <div class="small text-muted">Biarkan kolom file kosong jika tidak ingin mengganti gambar.</div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Singkat</label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ $descVal }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeaturedEdit"
                           @checked((bool) $featuredVal)>
                    <label class="form-check-label" for="isFeaturedEdit">Tampilkan sebagai look unggulan</label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn rounded-pill px-4 text-white fw-semibold" style="background: var(--mua-rose);">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection