{{-- Pemilik: P3. Variabel: $action, $method (POST|PUT), $brand (opsional) --}}
@php $brand = $brand ?? null; @endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="mb-4">
        <label for="name" class="form-label fw-semibold" style="color: var(--mua-espresso);">
            Nama Brand <span style="color: var(--mua-rose);">*</span>
        </label>
        <input type="text"
               id="name"
               name="name"
               value="{{ old('name', $brand?->name) }}"
               required
               class="form-control rounded-3 @error('name') is-invalid @enderror"
               style="border-color: var(--mua-blush);">
        @error('name')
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
                  style="border-color: var(--mua-blush);">{{ old('description', $brand?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback fw-medium">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="logo" class="form-label fw-semibold" style="color: var(--mua-espresso);">
            Logo
        </label>

        @if ($brand?->logo)
            <div class="mb-2">
                <img src="{{ asset($brand->logo) }}"
                     alt="Logo {{ $brand->name }}"
                     class="rounded-3 border bg-white object-fit-contain p-2"
                     style="width: 80px; height: 80px; border-color: var(--mua-blush) !important;">
                <div class="form-text mt-1">Kosongkan jika tidak ingin mengganti logo.</div>
            </div>
        @endif

        <input type="file"
               id="logo"
               name="logo"
               accept="image/png,image/jpeg,image/webp"
               class="form-control rounded-3 @error('logo') is-invalid @enderror"
               style="border-color: var(--mua-blush);">
        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        @error('logo')
            <div class="invalid-feedback fw-medium">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 pt-2">
        <button type="submit"
                class="btn rounded-pill px-4 py-2 fw-semibold text-white"
                style="background-color: var(--mua-rose); border-color: var(--mua-rose);">
            Simpan
        </button>
        <a href="{{ route('admin.brands.index') }}"
           class="btn rounded-pill px-4 py-2 fw-semibold"
           style="border-color: var(--mua-blush); color: var(--mua-espresso);">
            Batal
        </a>
    </div>
</form>