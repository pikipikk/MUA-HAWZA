@push('styles')
<style>
    .btn-primary {
        --bs-btn-bg: var(--mua-rose); --bs-btn-border-color: var(--mua-rose);
        --bs-btn-hover-bg: #b56d69; --bs-btn-hover-border-color: #b56d69;
        --bs-btn-active-bg: #b56d69; --bs-btn-active-border-color: #b56d69;
    }
    .btn-outline-secondary{
        --bs-btn-color: var(--mua-espresso); --bs-btn-border-color: var(--mua-blush);
        --bs-btn-hover-color: var(--mua-rose); --bs-btn-hover-bg: #fff; --bs-btn-hover-border-color: var(--mua-rose);
        --bs-btn-active-color: var(--mua-rose); --bs-btn-active-bg: #fff; --bs-btn-active-border-color: var(--mua-rose);
    }
    .form-control:focus { border-color: var(--mua-rose); box-shadow: 0 0 0 .25rem rgba(242,201,196,.7); }
</style>
@endpush

<div class="row g-3">
    <div class="col-12 col-md-8">
        <label for="name" class="form-label fw-semibold">Nama layanan</label>
        <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required
               placeholder="Contoh: Makeup Wisuda" class="form-control @error('name') is-invalid @enderror">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="category" class="form-label fw-semibold">Kategori</label>
        <input type="text" id="category" name="category" list="categoryList" value="{{ old('category', $service->category ?? '') }}" required
               placeholder="Wisuda, Pesta, Pernikahan" class="form-control @error('category') is-invalid @enderror">
        <datalist id="categoryList">
            @foreach (['Wisuda', 'Pesta', 'Pernikahan', 'Photoshoot'] as $c)
                <option value="{{ $c }}">
            @endforeach
        </datalist>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" id="price" name="price" min="0" step="1000" inputmode="numeric"
               value="{{ old('price', $service->price ?? '') }}" required
               placeholder="250000" class="form-control @error('price') is-invalid @enderror">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="image" class="form-label fw-semibold">Gambar</label>
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
               class="form-control @error('image') is-invalid @enderror">
        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

        @if (! empty($service->image))
            <div class="d-flex align-items-center gap-3 mt-3">
                <img src="{{ asset($service->image) }}" alt="{{ $service->name }}"
                     class="img-thumbnail object-fit-cover" style="width: 64px; height: 64px;">
                <small class="text-muted">Gambar saat ini. Pilih file baru jika ingin menggantinya.</small>
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Jelaskan isi paket, durasi, atau hal yang sudah termasuk"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex flex-column flex-sm-row gap-2 mt-4">
    <button type="submit" class="btn btn-primary">Simpan layanan</button>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>