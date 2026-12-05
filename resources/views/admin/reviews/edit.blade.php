@extends('layouts.admin')

@section('title', 'Edit Ulasan')
@section('page-title', 'Edit Ulasan')
@section('page-subtitle', 'Perbarui informasi ulasan pelanggan')

@section('content')
<div class="card border-0 shadow-sm mx-auto"
     style="max-width: 750px; border:1px solid #F2C9C4 !important; border-radius:1.5rem;">

    <div class="card-body p-4">

        <div class="mb-4">
            <h3 style="font-family:'Cormorant Garamond',Georgia,serif; color:#3B2A2A;">
                Informasi Ulasan
            </h3>

            <p class="text-muted small mb-0">
                Pelanggan: {{ $review->user->name ?? 'Pengguna' }}
            </p>

            <p class="text-muted small mb-0">
                Layanan: {{ $review->service->name ?? 'Tidak disebutkan' }}
            </p>
        </div>

        <form action="{{ route('admin.reviews.update', $review) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Rating Bintang</label>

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
                <label class="form-label fw-bold">Komentar</label>

                <textarea name="comment"
                          class="form-control"
                          rows="5"
                          required>{{ old('comment', $review->comment) }}</textarea>

                @error('comment')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Foto Ulasan</label>

                @if ($review->image)
                    <div class="mb-3">
                        <img
                            src="{{ Illuminate\Support\Facades\Storage::url($review->image) }}"
                            alt="Foto ulasan"
                            class="img-fluid rounded"
                            style="max-height:180px;">
                    </div>
                @else
                    <p class="text-muted small">Belum ada foto ulasan.</p>
                @endif

                <input type="file"
                       name="image"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </small>

                @error('image')
                    <small class="text-danger d-block">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit"
                        class="btn px-4"
                        style="background:#C9807C; color:white; border-radius:999px;">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.reviews.index') }}"
                   class="btn btn-outline-secondary"
                   style="border-radius:999px;">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection