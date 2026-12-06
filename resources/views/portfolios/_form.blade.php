{{-- Pemilik: P3. Variabel: $action, $method (POST|PUT), $portfolio (opsional) --}}
@php $portfolio = $portfolio ?? null; @endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="mb-4">
        <label for="title" class="form-label fw-semibold" style="color: var(--mua-espresso);">
            Judul <span style="color: var(--mua-rose);">*</span>
        </label>
        <input type="text"
               id="title"
               name="title"
               value="{{ old('title', $portfolio?->title) }}"
               required
               class="form-control rounded-3 @error('title') is-invalid @enderror"
               style="border-color: var(--mua-blush);">
        @error('title')
            <div class="invalid-feedback fw-medium">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="description" class="form-label fw-semibold" style="color: var(--mua-espresso);">
            Deskripsi
        </label>
        <textarea id="description"
                  name="description"
                  rows="3"
                  class="form-control rounded-3 @error('description') is-invalid @enderror"
                  style="border-color: var(--mua-blush);">{{ old('description', $portfolio?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback fw-medium">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="image" class="form-label fw-semibold" style="color: var(--mua-espresso);">
            Gambar @if (! $portfolio) <span style="color: var(--mua-rose);">*</span> @endif
        </label>

        @if ($portfolio?->image)
            <div class="mb-2">
                <img src="{{ asset($portfolio->image) }}"
                     alt="{{ $portfolio->title }}"
                     class="rounded-3 object-fit-cover border"
                     style="width: 128px; height: 128px; border-color: var(--mua-blush) !important;">
                <div class="form-text mt-1">Kosongkan jika tidak ingin mengganti gambar.</div>
            </div>
        @endif

        <input type="file"
               id="image"
               name="image"
               accept="image/png,image/jpeg,image/webp"
               @if (! $portfolio) required @endif
               class="form-control rounded-3 @error('image') is-invalid @enderror"
               style="border-color: var(--mua-blush);">
        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 3 MB.</div>
        @error('image')
            <div class="invalid-feedback fw-medium">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 pt-2">
        <button type="submit"
                class="btn rounded-pill px-4 py-2 fw-semibold text-white"
                style="background-color: var(--mua-rose); border-color: var(--mua-rose);">
            Simpan
        </button>
        <a href="{{ route('admin.portfolios.index') }}"
           class="btn rounded-pill px-4 py-2 fw-semibold"
           style="border-color: var(--mua-blush); color: var(--mua-espresso);">
            Batal
        </a>
    </div>
</form>