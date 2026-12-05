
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

    <div class="card border-0 shadow-sm mx-auto"
         style="max-width: 650px; border-radius: 15px;">

        <div class="card-body p-4">

            <form action="{{ route('reviews.update', $review->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Rating Bintang
                    </label>

                    <select name="rating" class="form-select" required>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}"
                                {{ old('rating', $review->rating) == $i ? 'selected' : '' }}>
                                {{ $i }} Bintang
                            </option>
                        @endfor
                    </select>

                    @error('rating')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        Komentar
                    </label>

                    <textarea name="comment"
                              class="form-control"
                              rows="5"
                              required>{{ old('comment', $review->comment) }}</textarea>

                    @error('comment')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">
                        Foto Ulasan (Opsional)
                    </label>

                    @if ($review->image)
                        <div class="mb-2">
                            <img
                                src="{{ Illuminate\Support\Facades\Storage::url($review->image) }}"
                                alt="Foto ulasan saat ini"
                                class="img-fluid rounded"
                                style="max-height: 180px;">
                        </div>
                    @endif

                    <input type="file"
                           name="image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                        Maksimal 2 MB.
                    </small>

                    @error('image')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn px-4"
                            style="background-color: #C9807C; color: white;">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('reviews.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
