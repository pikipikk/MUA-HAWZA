@push('styles')
<style>
    .service-form-card {
        max-width: 860px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .service-form-card { padding: 32px 36px; }
    }

    .service-form-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .service-form-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .service-form-card .form-control {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .service-form-card .form-control::placeholder {
        color: #a69999;
    }
    .service-form-card .form-control:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .service-form-card .form-control[type="file"] {
        padding: 8px 12px;
    }
    .service-form-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Pratinjau Foto Saat Ini (Senada dengan Desain Portofolio) */
    .current-photo-box {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 14px 16px;
    }
    .current-photo-thumb {
        width: 64px;
        height: 64px;
        border-radius: 10px;
        object-fit: cover;
        object-position: 50% 25%;
        border: 1px solid #e2d7d0;
        flex-shrink: 0;
    }
    .gallery-item-card {
        background: #ffffff;
        border: 1px solid #e5dcd7;
        border-radius: 12px;
        padding: 6px;
        text-align: center;
        cursor: pointer;
        transition: border-color .2s ease;
    }
    .gallery-item-card:hover {
        border-color: var(--mua-rose, #c9807c);
    }
    .gallery-item-card img {
        width: 72px;
        height: 72px;
        object-fit: cover;
        object-position: 50% 25%;
        border-radius: 8px;
        display: block;
        margin-bottom: 6px;
    }

    /* Footer Tombol Rata Kanan */
    .service-footer-actions {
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

<div class="service-form-card">
    <div class="row g-3 g-md-4">
        {{-- Baris 1: Nama Layanan & Kategori --}}
        <div class="col-12 col-md-6">
            <label for="name" class="form-label">Nama Layanan</label>
            <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required
                   placeholder="Contoh: Makeup Wisuda" class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 col-md-6">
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

        {{-- Baris 2: Harga & Foto Utama --}}
        <div class="col-12 col-md-6">
            <label for="price" class="form-label">Harga (Rp)</label>
            <input type="number" id="price" name="price" min="0" step="1000" inputmode="numeric"
                   value="{{ old('price', $service->price ?? '') }}" required
                   placeholder="250000" class="form-control @error('price') is-invalid @enderror">
            <div class="form-text">Masukkan nominal angka tanpa titik atau koma.</div>
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="image" class="form-label">
                {{ !empty($service->image) ? 'Ganti Foto Utama' : 'Foto Utama' }}
                <span class="label-opt">(Opsional)</span>
            </label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">Foto sampul kartu layanan. JPG, PNG, atau WEBP (maks. 10 MB).</div>
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Box Foto Utama Saat Ini --}}
        @if (! empty($service->image))
            <div class="col-12">
                <div class="current-photo-box d-flex align-items-center gap-3">
                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" class="current-photo-thumb">
                    <div>
                        <div class="fw-semibold" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a);">Foto Utama Saat Ini</div>
                        <div class="text-muted" style="font-size: 13px;">Biarkan kolom file kosong jika tidak ingin mengganti foto sampul.</div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Baris 3: Kumpulan Foto Tambahan --}}
        <div class="col-12">
            <label for="images" class="form-label">
                Kumpulan Foto Layanan <span class="label-opt">(Opsional &bull; Bisa pilih banyak)</span>
            </label>
            <input type="file" id="images" name="images[]" multiple accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
            <div class="form-text">Tahan tombol <kbd>Ctrl</kbd> / <kbd>Cmd</kbd> saat memilih file untuk mengunggah beberapa foto sekaligus (maks. 10 MB per foto).</div>
            @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror

            {{-- Pratinjau Foto Baru yang Dipilih --}}
            <div id="newImagesPreview" class="d-flex flex-wrap gap-2 mt-2"></div>

            {{-- Daftar Kumpulan Foto Saat Ini (Saat Edit) --}}
            @if (! empty($service->images))
                <div class="current-photo-box mt-3">
                    <div class="fw-semibold mb-1" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a);">Kumpulan Foto Galeri Saat Ini</div>
                    <div class="text-muted mb-3" style="font-size: 13px;">Centang kotak <strong>Hapus</strong> di bawah foto jika ingin menghapusnya dari galeri.</div>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($service->images as $img)
                            <label class="gallery-item-card">
                                <img src="{{ asset($img) }}" alt="Foto layanan">
                                <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                    <input type="checkbox" name="remove_images[]" value="{{ $img }}" class="form-check-input m-0">
                                    <span class="text-danger fw-semibold" style="font-size: 12px;">Hapus</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Baris 4: Deskripsi Singkat --}}
        <div class="col-12">
            <label for="description" class="form-label">
                Deskripsi Singkat <span class="label-opt">(Opsional)</span>
            </label>
            <textarea id="description" name="description" rows="4"
                      placeholder="Jelaskan isi paket, durasi, atau hal yang sudah termasuk"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description ?? '') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Footer Tombol --}}
    <div class="service-footer-actions">
        <a href="{{ route('admin.services.index') }}" class="btn btn-mua-cancel">Batal</a>
        <button type="submit" class="btn btn-mua-save">
            {{ isset($service) && $service->exists ? 'Simpan Perubahan' : 'Simpan Layanan' }}
        </button>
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
        img.className = 'current-photo-thumb';
        preview.appendChild(img);
    });
});
</script>
@endpush