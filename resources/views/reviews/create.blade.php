
@extends('layouts.app')

@section('content')

<style>
    .review-page {
        background: #fff8f7;
        min-height: 85vh;
        padding: 55px 15px;
    }

    .review-heading {
        color: #3B2A2A;
        font-weight: 700;
    }

    .review-subtitle {
        color: #927c79;
    }

    .review-card {
        max-width: 720px;
        margin: auto;
        background: #ffffff;
        border: none;
        border-radius: 22px;
        box-shadow: 0 10px 35px rgba(80, 45, 45, .09);
    }

    .review-card .card-body {
        padding: 38px;
    }

    .form-label {
        color: #493333;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .form-control {
        border: 1px solid #eadbd8;
        border-radius: 11px;
        padding: 12px 15px;
    }

    .form-control:focus {
        border-color: #C9807C;
        box-shadow: 0 0 0 3px rgba(201,128,124,.12);
    }

    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        font-size: 38px;
        color: #ddd;
        cursor: pointer;
        transition: .2s;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #E5B84B;
    }

    .rating-text {
        color: #B8935A;
        font-size: 14px;
        margin-top: 5px;
    }

    .upload-area {
        border: 2px dashed #dfb9b5;
        border-radius: 14px;
        padding: 25px;
        text-align: center;
        background: #fffafa;
        cursor: pointer;
    }

    .upload-area:hover {
        background: #fff2f1;
    }

    #preview-image {
        display: none;
        max-width: 100%;
        max-height: 250px;
        object-fit: contain;
        border-radius: 12px;
        margin: 15px auto 0;
    }

    .btn-submit {
        background: #C9807C;
        color: white;
        border: none;
        border-radius: 25px;
        padding: 12px 30px;
        font-weight: 600;
    }

    .btn-submit:hover {
        background: #ae6663;
        color: white;
    }

    .btn-cancel {
        border-radius: 25px;
        padding: 12px 25px;
    }

    @media(max-width:576px) {
        .review-card .card-body {
            padding: 23px;
        }
    }
</style>

<div class="review-page">

    <div class="text-center mb-5">
        <p class="text-uppercase mb-2"
           style="color:#B8935A; letter-spacing:4px; font-size:13px;">
            MUA HAWZA BEAUTY & BRIDAL STUDIO
        </p>

        <h1 class="review-heading">Bagikan Pengalamanmu</h1>

        <p class="review-subtitle">
            Ceritakan pengalaman dan kepuasanmu bersama layanan kami.
        </p>
    </div>

    <div class="card review-card">
        <div class="card-body">

            <div class="text-center mb-4">
                <h4 class="review-heading">Tulis Ulasan</h4>
                <p class="review-subtitle">
                    Pendapatmu sangat berarti bagi kami ❤️
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    Periksa kembali data ulasan yang kamu masukkan.
                </div>
            @endif

            <form action="{{ route('reviews.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- PILIH LAYANAN --}}
                <div class="mb-4">
                    <label for="service_id" class="form-label">
                        Pilih Layanan
                    </label>

                    <select name="service_id"
                            id="service_id"
                            class="form-control @error('service_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Layanan --</option>

                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('service_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- RATING --}}
                <div class="mb-4">
                    <label class="form-label">Berikan Rating</label>

                    <div class="star-rating">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio"
                                   id="star{{ $i }}"
                                   name="rating"
                                   value="{{ $i }}"
                                   {{ old('rating') == $i ? 'checked' : '' }}
                                   required>

                            <label for="star{{ $i }}">★</label>
                        @endfor
                    </div>

                    <div class="rating-text" id="rating-text">
                        Pilih bintang sesuai pengalamanmu
                    </div>

                    @error('rating')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- KOMENTAR --}}
                <div class="mb-4">
                    <label class="form-label">Deskripsi Pengalaman</label>

                    <textarea name="comment"
                              class="form-control"
                              rows="5"
                              maxlength="2000"
                              required
                              placeholder="Ceritakan pengalamanmu menggunakan jasa MUA HAWZA...">{{ old('comment') }}</textarea>

                    @error('comment')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- FOTO --}}
                <div class="mb-4">
                    <label class="form-label">
                        Upload Foto Ulasan
                        <span class="text-muted fw-normal">(Opsional)</span>
                    </label>

                    <label for="image" class="upload-area d-block">
                        <div style="font-size:35px;">📷</div>

                        <div class="fw-semibold" style="color:#493333;">
                            Klik untuk memilih foto
                        </div>

                        <small class="text-muted">
                            JPG, JPEG, PNG, WEBP (Maksimal 2 MB)
                        </small>

                        <img id="preview-image" alt="Preview foto ulasan">
                    </label>

                    <input type="file"
                           id="image"
                           name="image"
                           class="form-control mt-2"
                           accept=".jpg,.jpeg,.png,.webp">

                    @error('image')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <div class="d-flex flex-wrap gap-2 justify-content-between mt-4">

                    <a href="{{ route('reviews.index') }}"
                       class="btn btn-outline-secondary btn-cancel">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn btn-submit">
                        Kirim Ulasan ❤️
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
    // Preview foto sebelum dikirim
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview-image');

        if (!file) {
            preview.src = '';
            preview.style.display = 'none';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB!');
            event.target.value = '';
            preview.src = '';
            preview.style.display = 'none';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });

    // Teks rating bintang
    const ratingTexts = {
        1: '⭐ Sangat kurang',
        2: '⭐⭐ Kurang',
        3: '⭐⭐⭐ Cukup',
        4: '⭐⭐⭐⭐ Memuaskan',
        5: '⭐⭐⭐⭐⭐ Sangat memuaskan!'
    };

    document.querySelectorAll('input[name="rating"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.getElementById('rating-text').textContent =
                ratingTexts[this.value];
        });
    });

    // Menampilkan kembali rating lama jika validasi gagal
    const selectedRating = document.querySelector('input[name="rating"]:checked');

    if (selectedRating) {
        document.getElementById('rating-text').textContent =
            ratingTexts[selectedRating.value];
    }
</script>

@endsection
