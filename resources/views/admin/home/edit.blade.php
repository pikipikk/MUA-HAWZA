@extends('layouts.admin')

@section('title', 'Kelola Konten Beranda')
@section('page-title', 'Konten Beranda')
@section('page-subtitle', 'Atur teks hero, foto utama, profil owner, dan keunggulan layanan di halaman depan')

@push('styles')
<style>
    .home-form-card {
        max-width: 860px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .home-form-card { padding: 32px 36px; }
    }

    .home-section-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.45rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 4px;
    }
    .home-section-sub {
        font-size: 13px;
        color: #7d6d6d;
        margin-bottom: 18px;
    }
    .home-section-divider {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #eee6e2;
    }

    .home-form-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .home-form-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .home-form-card .form-control {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .home-form-card .form-control::placeholder {
        color: #a69999;
    }
    .home-form-card .form-control:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .home-form-card .form-control[type="file"] {
        padding: 8px 12px;
    }
    .home-form-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Pratinjau Foto & Grup Keunggulan */
    .mua-soft-box {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 12px 16px;
    }
    .home-photo-thumb {
        width: 58px;
        height: 58px;
        border-radius: 10px;
        object-fit: cover;
        object-position: 50% 25%;
        border: 1px solid #e2d7d0;
        flex-shrink: 0;
    }
    .perk-item-box {
        background-color: #fdfaf8;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 16px 18px;
    }

    /* Header Action & Footer Tombol */
    .btn-mua-top-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border: 1px solid var(--mua-blush, #F2C9C4);
        color: var(--mua-espresso, #3B2A2A);
        border-radius: 999px;
        font-weight: 600;
        font-size: 13px;
        padding: 8px 18px;
        text-decoration: none;
        transition: all .2s ease;
    }
    .btn-mua-top-outline:hover {
        border-color: var(--mua-rose, #C9807C);
        color: var(--mua-rose, #C9807C);
        background: #ffffff;
    }

    .home-footer-actions {
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #eee6e2;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
    }
    .btn-mua-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 26px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        color: var(--mua-espresso, #3b2a2a);
        background-color: #ffffff;
        border: 1px solid #cfc7c3;
        transition: all .2s ease;
    }
    .btn-mua-cancel:hover {
        background-color: #faf6f4;
        border-color: var(--mua-espresso, #3b2a2a);
        color: var(--mua-espresso, #3b2a2a);
    }
    .btn-mua-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 28px;
        font-size: 14px;
        font-weight: 600;
        color: #ffffff;
        background-color: var(--mua-rose, #c9807c);
        border: 1px solid var(--mua-rose, #c9807c);
        transition: all .2s ease;
    }
    .btn-mua-save:hover,
    .btn-mua-save:active {
        background-color: #b56d69;
        border-color: #b56d69;
        color: #ffffff;
    }
</style>
@endpush

@section('content')
@php
    $resolveHomeImg = function ($raw) {
        if (!is_string($raw) || trim($raw) === '') {
            return '';
        }
        $clean = ltrim(trim($raw), '/');
        if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }
        $storageRel = \Illuminate\Support\Str::startsWith($clean, 'storage/')
            ? substr($clean, strlen('storage/'))
            : $clean;

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storageRel)) {
            return asset('storage/' . $storageRel);
        }
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }
        if (file_exists(public_path('images/' . $clean))) {
            return asset('images/' . $clean);
        }
        return '';
    };

    $heroMainUrl  = $resolveHomeImg($setting->hero_main_image ?? null);
    $heroClassUrl = $resolveHomeImg($setting->hero_class_image ?? null);
    $ownerImgUrl  = $resolveHomeImg($setting->owner_image ?? null);
@endphp

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" style="max-width: 860px;" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" style="max-width: 860px;">
        <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" class="home-form-card">
    @csrf
    @method('PUT')

    {{-- Header dalam Kartu --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-4" style="border-bottom: 1px solid #eee6e2;">
        <div>
            <h2 class="home-section-title fs-3 mb-0">Kelola Konten Beranda</h2>
            <p class="text-muted small mb-0">Perubahan akan langsung tampil pada halaman depan website</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.portfolios.index') }}" class="btn-mua-top-outline">Kelola Portofolio</a>
            <a href="{{ route('home') }}" target="_blank" class="btn-mua-top-outline">Lihat Beranda ↗</a>
        </div>
    </div>

    {{-- Bagian 1: Hero --}}
    <h3 class="home-section-title">Bagian Hero</h3>
    <p class="home-section-sub">Teks sambutan utama dan foto unggulan yang pertama dilihat pengunjung.</p>

    <div class="row g-3 g-md-4">
        <div class="col-12 col-md-6">
            <label for="hero_pill" class="form-label">Label / Pill Hero</label>
            <input type="text"
                   id="hero_pill"
                   name="hero_pill"
                   class="form-control @error('hero_pill') is-invalid @enderror"
                   value="{{ old('hero_pill', $setting->hero_pill) }}"
                   placeholder="Makeup Artist & Beauty Studio"
                   required>
            @error('hero_pill') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="hero_headline" class="form-label">Judul Utama (Headline)</label>
            <input type="text"
                   id="hero_headline"
                   name="hero_headline"
                   class="form-control @error('hero_headline') is-invalid @enderror"
                   value="{{ old('hero_headline', $setting->hero_headline) }}"
                   placeholder="Tampil Memukau di Setiap Momen Spesial"
                   required>
            @error('hero_headline') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
            <label for="hero_subcopy" class="form-label">Subjudul / Deskripsi Hero <span class="label-opt">(Opsional)</span></label>
            <textarea id="hero_subcopy"
                      name="hero_subcopy"
                      rows="3"
                      class="form-control @error('hero_subcopy') is-invalid @enderror"
                      placeholder="Deskripsi singkat layanan riasan studio Anda...">{{ old('hero_subcopy', $setting->hero_subcopy) }}</textarea>
            @error('hero_subcopy') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Foto Utama Hero --}}
        <div class="col-12 col-md-6">
            <label for="hero_main_image" class="form-label">
                Foto Utama Hero <span class="label-opt">(Opsional)</span>
            </label>
            <input type="file"
                   id="hero_main_image"
                   name="hero_main_image"
                   accept="image/png,image/jpeg,image/webp"
                   data-preview-target="heroMainPreview"
                   class="form-control home-img-input @error('hero_main_image') is-invalid @enderror">
            <div class="form-text">Format JPG, PNG, atau WEBP.</div>
            @error('hero_main_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div class="mua-soft-box d-flex align-items-center gap-3 mt-2 {{ $heroMainUrl === '' ? 'd-none' : '' }}" id="heroMainPreviewBox">
                <img src="{{ $heroMainUrl }}" id="heroMainPreview" alt="Foto Utama Hero" class="home-photo-thumb">
                <div class="min-w-0">
                    <div class="fw-semibold" style="font-size: 13px; color: var(--mua-espresso, #3b2a2a);" id="heroMainPreviewLabel">Foto Utama Saat Ini</div>
                    <div class="text-muted text-truncate" style="font-size: 12px;" id="heroMainPreviewSub">Biarkan kosong jika tidak diganti</div>
                </div>
            </div>
        </div>

        {{-- Foto Kelas / Makeup --}}
        <div class="col-12 col-md-6">
            <label for="hero_class_image" class="form-label">
                Foto Kelas / Makeup <span class="label-opt">(Opsional)</span>
            </label>
            <input type="file"
                   id="hero_class_image"
                   name="hero_class_image"
                   accept="image/png,image/jpeg,image/webp"
                   data-preview-target="heroClassPreview"
                   class="form-control home-img-input @error('hero_class_image') is-invalid @enderror">
            <div class="form-text">Format JPG, PNG, atau WEBP.</div>
            @error('hero_class_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div class="mua-soft-box d-flex align-items-center gap-3 mt-2 {{ $heroClassUrl === '' ? 'd-none' : '' }}" id="heroClassPreviewBox">
                <img src="{{ $heroClassUrl }}" id="heroClassPreview" alt="Foto Kelas Makeup" class="home-photo-thumb">
                <div class="min-w-0">
                    <div class="fw-semibold" style="font-size: 13px; color: var(--mua-espresso, #3b2a2a);" id="heroClassPreviewLabel">Foto Kelas Saat Ini</div>
                    <div class="text-muted text-truncate" style="font-size: 12px;" id="heroClassPreviewSub">Biarkan kosong jika tidak diganti</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 2: Profil MUA / Owner --}}
    <div class="home-section-divider">
        <h3 class="home-section-title">Profil MUA / Owner</h3>
        <p class="home-section-sub">Foto profil dan perkenalan singkat yang tampil pada bagian profil studio.</p>

        <div class="row g-3 g-md-4">
            <div class="col-12 col-md-6">
                <label for="owner_image" class="form-label">
                    Foto Profil Owner <span class="label-opt">(Opsional)</span>
                </label>
                <input type="file"
                       id="owner_image"
                       name="owner_image"
                       accept="image/png,image/jpeg,image/webp"
                       data-preview-target="ownerImgPreview"
                       class="form-control home-img-input @error('owner_image') is-invalid @enderror">
                <div class="form-text">Disarankan foto portrait dengan pencahayaan jelas.</div>
                @error('owner_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6 d-flex align-items-end">
                <div class="mua-soft-box d-flex align-items-center gap-3 w-100 {{ $ownerImgUrl === '' ? 'd-none' : '' }}" id="ownerImgPreviewBox">
                    <img src="{{ $ownerImgUrl }}" id="ownerImgPreview" alt="Foto Profil Owner" class="home-photo-thumb">
                    <div class="min-w-0">
                        <div class="fw-semibold" style="font-size: 13px; color: var(--mua-espresso, #3b2a2a);" id="ownerImgPreviewLabel">Foto Owner Saat Ini</div>
                        <div class="text-muted text-truncate" style="font-size: 12px;" id="ownerImgPreviewSub">Biarkan kosong jika tidak diganti</div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label for="owner_bio" class="form-label">Bio Singkat Owner <span class="label-opt">(Opsional)</span></label>
                <textarea id="owner_bio"
                          name="owner_bio"
                          rows="3"
                          class="form-control @error('owner_bio') is-invalid @enderror"
                          placeholder="Ceritakan pengalaman, gaya riasan khas, dan pendekatan personal Anda...">{{ old('owner_bio', $setting->owner_bio) }}</textarea>
                @error('owner_bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- Bagian 3: Keunggulan Layanan (3 Poin) --}}
    <div class="home-section-divider">
        <h3 class="home-section-title">Keunggulan Layanan (3 Poin)</h3>
        <p class="home-section-sub">Tiga nilai utama studio yang ditampilkan untuk meyakinkan calon klien.</p>

        <div class="d-flex flex-column gap-3">
            @for ($i = 1; $i <= 3; $i++)
                <div class="perk-item-box">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="perk_{{ $i }}_title" class="form-label">Judul Keunggulan {{ $i }}</label>
                            <input type="text"
                                   id="perk_{{ $i }}_title"
                                   name="perk_{{ $i }}_title"
                                   class="form-control @error('perk_' . $i . '_title') is-invalid @enderror"
                                   value="{{ old('perk_' . $i . '_title', $setting->{'perk_' . $i . '_title'}) }}"
                                   required>
                            @error('perk_' . $i . '_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-8">
                            <label for="perk_{{ $i }}_desc" class="form-label">Deskripsi Keunggulan {{ $i }} <span class="label-opt">(Opsional)</span></label>
                            <input type="text"
                                   id="perk_{{ $i }}_desc"
                                   name="perk_{{ $i }}_desc"
                                   class="form-control @error('perk_' . $i . '_desc') is-invalid @enderror"
                                   value="{{ old('perk_' . $i . '_desc', $setting->{'perk_' . $i . '_desc'}) }}">
                            @error('perk_' . $i . '_desc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    {{-- Footer Tombol --}}
    <div class="home-footer-actions">
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-mua-cancel">Batal</a>
        <button type="submit" class="btn btn-mua-save">Simpan Pengaturan</button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.home-img-input').forEach(function (input) {
        input.addEventListener('change', function () {
            if (!this.files.length) return;
            const file = this.files[0];
            const targetId = this.dataset.previewTarget;
            const imgEl = document.getElementById(targetId);
            const boxEl = document.getElementById(targetId + 'Box');
            const labelEl = document.getElementById(targetId + 'Label');
            const subEl = document.getElementById(targetId + 'Sub');

            if (imgEl && boxEl) {
                imgEl.src = URL.createObjectURL(file);
                boxEl.classList.remove('d-none');
                if (labelEl) labelEl.textContent = 'Pratinjau Foto Baru';
                if (subEl) subEl.textContent = file.name;
            }
        });
    });
});
</script>
@endpush
@endsection