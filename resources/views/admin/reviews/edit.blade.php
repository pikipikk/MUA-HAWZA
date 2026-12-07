@extends('layouts.admin')

@section('title', 'Edit Ulasan')
@section('page-title', 'Edit Ulasan')
@section('page-subtitle', 'Perbarui informasi ulasan pelanggan')

@push('styles')
<style>
    .review-admin-card {
        max-width: 780px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .review-admin-card { padding: 32px 36px; }
    }

    .review-card-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.65rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 10px;
    }

    /* Info Pelanggan & Layanan */
    .review-meta-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .review-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 999px;
        padding: 5px 14px;
        font-size: 12.5px;
        color: var(--mua-espresso, #3b2a2a);
    }
    .review-meta-pill span {
        color: #7d6d6d;
    }

    .review-admin-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .review-admin-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .review-admin-card .form-control,
    .review-admin-card .form-select {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .review-admin-card .form-control:focus,
    .review-admin-card .form-select:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .review-admin-card .form-control[type="file"] {
        padding: 8px 12px;
    }
    .review-admin-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Pratinjau Foto */
    .mua-soft-box {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 12px 16px;
    }
    .review-photo-thumb {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #e2d7d0;
        flex-shrink: 0;
    }

    /* Footer Tombol Rata Kanan */
    .review-footer-actions {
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
    $resolveReviewImg = function ($raw) {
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

    $reviewImgUrl = $resolveReviewImg($review->image ?? null);
    $hasMissingFile = !empty($review->image) && $reviewImgUrl === '';
@endphp

@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" style="max-width: 780px;">
        <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="review-admin-card">
    {{-- Header Informasi Ulasan --}}
    <div class="pb-3 mb-4" style="border-bottom: 1px solid #eee6e2;">
        <h3 class="review-card-title">Informasi Ulasan</h3>
        <div class="review-meta-row">
            <div class="review-meta-pill">
                <span>Pelanggan:</span>
                <strong>{{ $review->user->name ?? 'Pengguna' }}</strong>
            </div>
            <div class="review-meta-pill">
                <span>Layanan:</span>
                <strong>{{ $review->service->name ?? 'Tidak disebutkan' }}</strong>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.reviews.update', $review) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3 g-md-4">
            {{-- Rating Bintang --}}
            <div class="col-12">
                <label for="rating" class="form-label">Rating Bintang</label>
                <select id="rating"
                        name="rating"
                        class="form-select @error('rating') is-invalid @enderror"
                        required>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ old('rating', $review->rating) == $i ? 'selected' : '' }}>
                            {{ str_repeat('★', $i) . str_repeat('☆', 5 - $i) }} — {{ $i }} Bintang
                        </option>
                    @endfor
                </select>
                @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Komentar --}}
            <div class="col-12">
                <label for="comment" class="form-label">Komentar</label>
                <textarea id="comment"
                          name="comment"
                          class="form-control @error('comment') is-invalid @enderror"
                          rows="5"
                          required>{{ old('comment', $review->comment) }}</textarea>
                @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Foto Ulasan --}}
            <div class="col-12">
                <label for="image" class="form-label">
                    {{ $reviewImgUrl !== '' ? 'Ganti Foto Ulasan' : 'Foto Ulasan' }}
                    <span class="label-opt">(Opsional)</span>
                </label>

                <input type="file"
                       id="image"
                       name="image"
                       class="form-control @error('image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                <div class="form-text">
                    Kosongkan jika tidak ingin mengganti foto. Format JPG, PNG, atau WEBP (maks. 2 MB).
                </div>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

                {{-- Kotak Pratinjau Foto --}}
                <div class="mua-soft-box d-flex align-items-center gap-3 mt-3 {{ $reviewImgUrl === '' ? 'd-none' : '' }}" id="reviewAdminPreviewBox">
                    <img src="{{ $reviewImgUrl }}"
                         id="reviewAdminPreviewImg"
                         alt="Foto ulasan"
                         class="review-photo-thumb">
                    <div class="min-w-0">
                        <div class="fw-semibold" id="reviewAdminPreviewTitle" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a);">
                            Foto Ulasan Saat Ini
                        </div>
                        <div class="text-muted text-truncate" id="reviewAdminPreviewDesc" style="font-size: 13px;">
                            Biarkan kolom file kosong jika tidak ingin mengganti foto.
                        </div>
                    </div>
                </div>

                @if ($hasMissingFile)
                    <div class="mua-soft-box mt-3 text-muted small" id="reviewMissingNotice">
                        File foto lama tidak ditemukan di penyimpanan server. Silakan unggah foto baru jika diperlukan.
                    </div>
                @endif
            </div>
        </div>

        {{-- Footer Tombol --}}
        <div class="review-footer-actions">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-mua-cancel">Batal</a>
            <button type="submit" class="btn btn-mua-save">Simpan Perubahan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput   = document.getElementById('image');
    const previewBox   = document.getElementById('reviewAdminPreviewBox');
    const previewImg   = document.getElementById('reviewAdminPreviewImg');
    const previewTitle = document.getElementById('reviewAdminPreviewTitle');
    const previewDesc  = document.getElementById('reviewAdminPreviewDesc');
    const missingNote  = document.getElementById('reviewMissingNotice');
    const MAX_BYTES    = 2 * 1024 * 1024; // 2 MB

    imageInput?.addEventListener('change', function () {
        if (!this.files.length) return;
        const file = this.files[0];

        if (file.size > MAX_BYTES) {
            alert(`Ukuran file "${file.name}" melebihi 2 MB.`);
            this.value = '';
            return;
        }

        if (previewImg && previewBox) {
            previewImg.src = URL.createObjectURL(file);
            previewBox.classList.remove('d-none');
            if (missingNote) missingNote.classList.add('d-none');
            if (previewTitle) previewTitle.textContent = 'Pratinjau Foto Baru';
            if (previewDesc) previewDesc.textContent = `${file.name} siap diunggah.`;
        }
    });
});
</script>
@endpush
@endsection