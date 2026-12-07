
@extends('layouts.app')

@section('title', 'Edit Ulasan')

@push('styles')
<style>
    .review-edit-header-pill {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        color: var(--mua-gold, #B8935A);
    }
    .review-edit-header-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 2.25rem;
        color: var(--mua-espresso, #3B2A2A);
    }
    .review-edit-header-sub {
        font-size: 14.5px;
        color: #7d6d6d;
    }

    .review-form-card {
        max-width: 720px;
        margin: 0 auto;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .review-form-card { padding: 32px 36px; }
    }

    .review-form-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .review-form-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .review-form-card .form-control,
    .review-form-card .form-select {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .review-form-card .form-control::placeholder {
        color: #a69999;
    }
    .review-form-card .form-control:focus,
    .review-form-card .form-select:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .review-form-card .form-control[type="file"] {
        padding: 8px 12px;
    }
    .review-form-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Pratinjau Foto Ulasan */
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
    $reviewImgUrl = '';
    if (!empty($review->image)) {
        $reviewImgUrl = str_starts_with($review->image, 'images/')
            ? asset($review->image)
            : \Illuminate\Support\Facades\Storage::url($review->image);
    }
@endphp

<div class="container py-4 py-lg-5">
    <div class="text-center mb-4">
        <p class="review-edit-header-pill mb-2">Testimoni Pelanggan</p>
        <h2 class="review-edit-header-title mb-1">Edit Ulasan</h2>
        <p class="review-edit-header-sub mb-0">Perbarui ulasan dan pengalamanmu bersama MUA HAWZA.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mx-auto mb-4" style="max-width: 720px;">
            <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reviews.update', $review->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="review-form-card">
        @csrf
        @method('PUT')

        <div class="row g-3 g-md-4">

            {{-- Pilih Layanan --}}
            <div class="col-12">
                <label for="service_id" class="form-label">Pilih Layanan</label>

                <select id="service_id"
                        name="service_id"
                        class="form-select @error('service_id') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih Layanan --</option>

                    @foreach ($services as $service)
                        <option value="{{ $service->id }}"
                            {{ old('service_id', $review->service_id) == $service->id ? 'selected' : '' }}>
                            {{ $service->name }}
                        </option>
                    @endforeach
                </select>

                @error('service_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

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
                @error('rating')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Komentar --}}
            <div class="col-12">
                <label for="comment" class="form-label">Komentar &amp; Pengalaman</label>
                <textarea id="comment"
                          name="comment"
                          rows="5"
                          placeholder="Ceritakan hasil riasan, ketahanan makeup, dan pelayanan yang kamu rasakan..."
                          class="form-control @error('comment') is-invalid @enderror"
                          required>{{ old('comment', $review->comment) }}</textarea>
                @error('comment')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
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
                       accept=".jpg,.jpeg,.png,.webp"
                       class="form-control @error('image') is-invalid @enderror">

                <div class="form-text">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</div>

                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                {{-- Kotak Pratinjau Foto --}}
                <div class="mua-soft-box d-flex align-items-center gap-3 mt-3 {{ $reviewImgUrl === '' ? 'd-none' : '' }}" id="reviewPreviewBox">
                    <img src="{{ $reviewImgUrl }}"
                         id="reviewPreviewImg"
                         alt="Foto ulasan saat ini"
                         class="review-photo-thumb">

                    <div class="min-w-0">
                        <div class="fw-semibold" id="reviewPreviewTitle" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a);">
                            Foto Ulasan Saat Ini
                        </div>
                        <div class="text-muted text-truncate" id="reviewPreviewDesc" style="font-size: 13px;">
                            Biarkan kolom file kosong jika tidak ingin mengganti foto.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Tombol --}}
        <div class="review-footer-actions">
            <a href="{{ route('reviews.index') }}" class="btn btn-mua-cancel">Batal</a>
            <button type="submit" class="btn btn-mua-save">Simpan Perubahan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput   = document.getElementById('image');
    const previewBox   = document.getElementById('reviewPreviewBox');
    const previewImg   = document.getElementById('reviewPreviewImg');
    const previewTitle = document.getElementById('reviewPreviewTitle');
    const previewDesc  = document.getElementById('reviewPreviewDesc');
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
            if (previewTitle) previewTitle.textContent = 'Pratinjau Foto Baru';
            if (previewDesc) previewDesc.textContent = `${file.name} siap diunggah.`;
        }
    });
});
</script>
@endpush
@endsection

