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

    /* Kotak Pratinjau Foto Saat Ini */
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

    /* Tombol Pilih & Pratinjau Foto Baru */
    .btn-pick-gallery {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--mua-espresso, #3b2a2a);
        background-color: #faf5f0;
        border: 1px dashed #c9a9a6;
        transition: all .2s ease;
    }
    .btn-pick-gallery:hover {
        background-color: #fdf4f2;
        border-color: var(--mua-rose, #c9807c);
        color: var(--mua-rose, #c9807c);
    }
    .new-thumb-wrap {
        position: relative;
        width: 72px;
        height: 72px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e2d7d0;
        background: #faf5f0;
    }
    .new-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: 50% 25%;
    }
    .btn-remove-new-thumb {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 20px;
        height: 20px;
        border: none;
        border-radius: 50%;
        background: rgba(59, 42, 42, 0.85);
        color: #ffffff;
        font-size: 12px;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .btn-remove-new-thumb:hover {
        background: var(--mua-rose, #c9807c);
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
            <div class="form-text">Foto sampul kartu layanan. JPG, PNG, atau WEBP (maks. 3 MB).</div>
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

        {{-- Baris 3: Kumpulan Foto Tambahan (Bisa tambah satuan maupun banyak) --}}
        <div class="col-12">
            <label class="form-label">
                Kumpulan Foto Layanan <span class="label-opt">(Opsional &bull; Bisa tambah satu per satu atau langsung banyak)</span>
            </label>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" id="btnPickImages" class="btn-pick-gallery">
                    + Pilih / Tambah Foto
                </button>
                <span class="text-muted" style="font-size: 13px;" id="imagesCountLabel">Belum ada foto dipilih</span>
            </div>

            <input type="file" id="images" name="images[]" multiple accept="image/png,image/jpeg,image/webp"
                   class="d-none @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">

            <div class="form-text">
                Klik tombol di atas berulang kali untuk menambah foto satu per satu, atau tahan <kbd>Ctrl</kbd> / <kbd>Cmd</kbd> untuk memilih banyak foto sekaligus (maks. 3 MB per foto).
            </div>
            @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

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
document.addEventListener('DOMContentLoaded', function () {
    const mainImageInput = document.getElementById('image');
    const input          = document.getElementById('images');
    const pickBtn        = document.getElementById('btnPickImages');
    const preview        = document.getElementById('newImagesPreview');
    const countLabel     = document.getElementById('imagesCountLabel');
    const MAX_BYTES      = 3 * 1024 * 1024; // 3 MB

    function sanitizeFile(file) {
        const cleanName = file.name.replace(/[^\w.\-]/g, '_');
        return new File([file], cleanName, {
            type: file.type,
            lastModified: file.lastModified,
        });
    }

    // Normalisasi nama & cek ukuran Foto Utama
    mainImageInput?.addEventListener('change', function () {
        if (!this.files.length) return;
        const file = this.files[0];

        if (file.size > MAX_BYTES) {
            alert(`Ukuran file "${file.name}" melebihi 3 MB.`);
            this.value = '';
            return;
        }

        const dt = new DataTransfer();
        dt.items.add(sanitizeFile(file));
        this.files = dt.files;
    });

    if (!input || !pickBtn) return;

    let fileBuffer = new DataTransfer();

    pickBtn.addEventListener('click', () => input.click());

    input.addEventListener('change', function () {
        for (const rawFile of this.files) {
            if (rawFile.size > MAX_BYTES) {
                alert(`Ukuran file "${rawFile.name}" melebihi 3 MB dan dilewati.`);
                continue;
            }

            const file = sanitizeFile(rawFile);
            const exists = Array.from(fileBuffer.files).some(
                f => f.name === file.name && f.size === file.size
            );
            if (!exists) {
                fileBuffer.items.add(file);
            }
        }
        renderGalleryQueue();
    });

    function removeAt(idx) {
        const next = new DataTransfer();
        Array.from(fileBuffer.files).forEach((file, i) => {
            if (i !== idx) next.items.add(file);
        });
        fileBuffer = next;
        renderGalleryQueue();
    }

    function renderGalleryQueue() {
        input.files = fileBuffer.files;

        const total = fileBuffer.files.length;
        countLabel.textContent = total ? `${total} foto siap diunggah` : 'Belum ada foto dipilih';
        preview.innerHTML = '';

        Array.from(fileBuffer.files).forEach((file, idx) => {
            const wrap = document.createElement('div');
            wrap.className = 'new-thumb-wrap';
            wrap.innerHTML = `
                <img src="${URL.createObjectURL(file)}" alt="${file.name}">
                <button type="button" class="btn-remove-new-thumb" title="Hapus foto">&times;</button>
            `;
            wrap.querySelector('button').addEventListener('click', () => removeAt(idx));
            preview.appendChild(wrap);
        });
    }
});
</script>
@endpush