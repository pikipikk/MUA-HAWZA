
@extends('layouts.app')

@section('content')
<div class="container py-5">

    <div class="text-center mb-4">
        <p class="text-uppercase mb-2"
           style="color: #B8935A; letter-spacing: 3px;">
            Testimoni Pelanggan
        </p>

        <h2 class="fw-bold" style="color: #3B2A2A;">
            Edit Ulasan
        </h2>

        <p style="color: #8A7775;">
            Perbarui ulasan dan pengalamanmu bersama MUA HAWZA.
        </p>
    </div>

    @push('styles')
    <style>
        .service-form-card .form-label {
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #5c4949;
            margin-bottom: 0.45rem;
        }

        .service-form-card .form-control,
        .service-form-card .form-select {
            border-radius: 0.85rem;
            border: 1px solid rgba(184, 147, 90, 0.35);
            background-color: #fcf9f8;
            padding: 0.68rem 1rem;
            font-size: 0.94rem;
            color: var(--mua-espresso);
            transition: all 0.2s ease;
        }

        .service-form-card .form-control:focus,
        .service-form-card .form-select:focus {
            background-color: #fff;
            border-color: var(--mua-rose);
            box-shadow: 0 0 0 0.22rem rgba(242, 201, 196, 0.55);
        }

        .service-form-card .form-control[type="file"] {
            padding: 0.52rem 0.85rem;
        }

        .service-form-card .form-text {
            font-size: 0.8rem;
            color: #7c6868;
            margin-top: 0.35rem;
        }

        .btn-mua-save {
            background-color: var(--mua-rose);
            border: 1px solid var(--mua-rose);
            color: #fff;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 0.68rem 1.85rem;
            border-radius: 999px;
            transition: all 0.2s ease;
        }

        .btn-mua-save:hover,
        .btn-mua-save:active {
            background-color: #b56d69;
            border-color: #b56d69;
            color: #fff;
        }

        .btn-mua-cancel {
            background-color: #fff;
            border: 1px solid rgba(201, 128, 124, 0.45);
            color: var(--mua-espresso);
            font-weight: 700;
            font-size: 0.92rem;
            padding: 0.68rem 1.75rem;
            border-radius: 999px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-mua-cancel:hover {
            background-color: #fdf7f6;
            border-color: var(--mua-rose);
            color: var(--mua-rose);
        }
    </style>
    @endpush

    <div class="service-form-card">
        <div class="card border-0 shadow-sm mx-auto"
             style="max-width: 650px; border-radius: 15px;">

            <div class="card-body p-4">
                <form action="{{ route('reviews.update', $review->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="rating" class="form-label">
                            Rating Bintang
                        </label>

                        <select id="rating" name="rating"
                                class="form-select @error('rating') is-invalid @enderror"
                                required>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}"
                                    {{ old('rating', $review->rating) == $i ? 'selected' : '' }}>
                                    {{ $i }} Bintang
                                </option>
                            @endfor
                        </select>

                        @error('rating')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="comment" class="form-label">
                            Komentar
                        </label>

                        <textarea id="comment" name="comment"
                                  class="form-control @error('comment') is-invalid @enderror"
                                  rows="5" required>{{ old('comment', $review->comment) }}</textarea>

                        @error('comment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">
                            Foto Ulasan (Opsional)
                        </label>

                        @if ($review->image)
                            <div class="mb-3">
                                <img
                                    src="{{ str_starts_with($review->image, 'images/') ? asset($review->image) : \Illuminate\Support\Facades\Storage::url($review->image) }}"
                                    alt="Foto ulasan saat ini"
                                    class="img-fluid rounded"
                                    style="max-height: 180px;">
                            </div>
                        @endif

                        <input type="file" id="image" name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">

                        <div class="form-text">
                            Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                        </div>

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn-mua-save">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('reviews.index') }}"
                           class="btn-mua-cancel">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
