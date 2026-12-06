@extends('layouts.app')

@section('title', 'Kelola Konten Beranda')

@section('content')
<div class="container py-4 py-lg-5" style="max-width: 900px;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="small text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 1.5px;">Admin Studio</div>
            <h1 class="font-display fw-bold mb-0" style="color: var(--mua-espresso);">Kelola Konten Beranda</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Kelola Portofolio</a>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-dark rounded-pill px-4">Lihat Beranda</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4">
        @csrf
        @method('PUT')

        <h5 class="fw-bold mb-3" style="color: var(--mua-espresso);">Bagian Hero</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Label / Pill Hero</label>
                <input type="text" name="hero_pill" class="form-control @error('hero_pill') is-invalid @enderror"
                       value="{{ old('hero_pill', $setting->hero_pill) }}" required>
                @error('hero_pill') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Judul Utama (Headline)</label>
                <input type="text" name="hero_headline" class="form-control @error('hero_headline') is-invalid @enderror"
                       value="{{ old('hero_headline', $setting->hero_headline) }}" required>
                @error('hero_headline') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Subjudul / Deskripsi Hero</label>
                <textarea name="hero_subcopy" rows="3" class="form-control @error('hero_subcopy') is-invalid @enderror">{{ old('hero_subcopy', $setting->hero_subcopy) }}</textarea>
                @error('hero_subcopy') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Foto Utama Hero</label>
                <input type="file" name="hero_main_image" accept="image/*" class="form-control @error('hero_main_image') is-invalid @enderror">
                @error('hero_main_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Foto Kelas / Makeup</label>
                <input type="file" name="hero_class_image" accept="image/*" class="form-control @error('hero_class_image') is-invalid @enderror">
                @error('hero_class_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <h5 class="fw-bold mb-3 pt-3 border-top" style="color: var(--mua-espresso);">Profil MUA / Owner</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Foto Profil Owner</label>
                <input type="file" name="owner_image" accept="image/*" class="form-control @error('owner_image') is-invalid @enderror">
                @error('owner_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Bio Singkat Owner</label>
                <textarea name="owner_bio" rows="3" class="form-control @error('owner_bio') is-invalid @enderror">{{ old('owner_bio', $setting->owner_bio) }}</textarea>
                @error('owner_bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <h5 class="fw-bold mb-3 pt-3 border-top" style="color: var(--mua-espresso);">Keunggulan Layanan (3 Poin)</h5>
        <div class="row g-3">
            @for ($i = 1; $i <= 3; $i++)
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Judul Keunggulan {{ $i }}</label>
                    <input type="text" name="perk_{{ $i }}_title" class="form-control @error('perk_' . $i . '_title') is-invalid @enderror"
                           value="{{ old('perk_' . $i . '_title', $setting->{'perk_' . $i . '_title'}) }}" required>
                    @error('perk_' . $i . '_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Deskripsi Keunggulan {{ $i }}</label>
                    <input type="text" name="perk_{{ $i }}_desc" class="form-control @error('perk_' . $i . '_desc') is-invalid @enderror"
                           value="{{ old('perk_' . $i . '_desc', $setting->{'perk_' . $i . '_desc'}) }}">
                    @error('perk_' . $i . '_desc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endfor
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn rounded-pill px-5 text-white fw-semibold" style="background: var(--mua-rose);">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection