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
    .service-form-card .form-control {
        border-radius: 0.85rem;
        border: 1px solid rgba(184, 147, 90, 0.35);
        background-color: #fcf9f8;
        padding: 0.68rem 1rem;
        font-size: 0.94rem;
        color: var(--mua-espresso);
        transition: all 0.2s ease;
    }
    .service-form-card .form-control:focus {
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
    }
    .btn-mua-cancel:hover {
        background-color: #fdf7f6;
        border-color: var(--mua-rose);
        color: var(--mua-rose);
    }
</style>
@endpush

<div class="service-form-card">
    <div class="row g-3 g-md-4">
        <div class="col-12 col-md-8">
            <label for="name" class="form-label">Nama Layanan</label>
            <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required
                   placeholder="Contoh: Makeup Wisuda" class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 col-md-4">
            <label for="category" class="form-label">Kategori</label>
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
            <label for="price" class="form-label">Harga (Rp)</label>
            <input type="number" id="price" name="price" min="0" step="1000" inputmode="numeric"
                   value="{{ old('price', $service->price ?? '') }}" required
                   placeholder="250000" class="form-control @error('price') is-invalid @enderror">
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Foto Utama (Untuk Card Atas) --}}
        <div class="col-12 col-md-8">
            <label for="image" class="form-label">Foto Utama</label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">Foto sampul untuk kartu layanan. JPG, PNG, atau WEBP (maks. 10 MB).</div>
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

            @if (! empty($service->image))
                <div class="d-flex align-items-center gap-3 mt-2">
                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}"
                         class="img-thumbnail object-fit-cover rounded-3" style="width: 64px; height: 64px;">
                    <small class="text-muted">Foto utama saat ini. Pilih file baru jika ingin menggantinya.</small>
                </div>
            @endif
        </div>

        {{-- Kumpulan Foto Tambahan (Untuk Galeri Geser di Detail Layanan) --}}
        <div class="col-12">
            <label for="images" class="form-label">
                Kumpulan Foto Layanan <span class="text-lowercase fw-normal text-muted">(bisa pilih banyak)</span>
            </label>
            <input type="file" id="images" name="images[]" multiple accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
            <div class="form-text">Tahan tombol <kbd>Ctrl</kbd> / <kbd>Cmd</kbd> saat memilih file untuk mengunggah beberapa foto sekaligus (maks. 10 MB per foto).</div>
            @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror

            {{-- Pratinjau Foto Baru yang Baru Dipilih --}}
            <div id="newImagesPreview" class="d-flex flex-wrap gap-2 mt-2"></div>

            {{-- Daftar Kumpulan Foto yang Sudah Tersimpan (Saat Edit) --}}
            @if (! empty($service->images))
                <div class="mt-3">
                    <small class="text-muted d-block mb-2">Kumpulan foto saat ini (centang kotak di bawah foto jika ingin menghapusnya):</small>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($service->images as $img)
                            <label class="text-center" style="cursor: pointer;">
                                <img src="{{ asset($img) }}" alt="Foto layanan"
                                     class="img-thumbnail object-fit-cover d-block mb-1 rounded-3" style="width: 76px; height: 76px;">
                                <input type="checkbox" name="remove_images[]" value="{{ $img }}" class="form-check-input">
                                <small class="text-danger fw-semibold" style="font-size: 0.72rem;">Hapus</small>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12">
            <label for="description" class="form-label">
                Deskripsi <span class="text-lowercase fw-normal text-muted">(opsional)</span>
            </label>
            <textarea id="description" name="description" rows="4"
                      placeholder="Jelaskan isi paket, durasi, atau hal yang sudah termasuk"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-3 mt-4 pt-2">
        <button type="submit" class="btn btn-mua-save">Simpan layanan</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-mua-cancel">Batal</a>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('images')?.addEventListener('change', function (e) {
    const preview = document.getElementById('newImagesPreview');
    preview.innerHTML = '';

    Array.from(e.target.files).forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'img-thumbnail object-fit-cover rounded-3';
        img.style.width = '72px';
        img.style.height = '72px';
        preview.appendChild(img);
    });
});
</script>
@endpush
