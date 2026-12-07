@php
    $portfolio = $portfolio ?? null;
    $currentFocus = old('focus_position', $portfolio->focus_position ?? '50% 25%');
    $currentImage = $portfolio->image ?? null;
    $previewUrl = '';

    if (!empty($currentImage)) {
        $clean = ltrim(trim($currentImage), '/');
        if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://'])) {
            $previewUrl = $clean;
        } else {
            $storageRel = \Illuminate\Support\Str::startsWith($clean, 'storage/')
                ? substr($clean, strlen('storage/'))
                : $clean;
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storageRel)) {
                $previewUrl = asset('storage/' . $storageRel);
            } elseif (file_exists(public_path($clean))) {
                $previewUrl = asset($clean);
            } elseif (file_exists(public_path('images/' . $clean))) {
                $previewUrl = asset('images/' . $clean);
            }
        }
    }
@endphp

@push('styles')
<style>
    .portfolio-form-card {
        max-width: 860px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .portfolio-form-card { padding: 32px 36px; }
    }

    .portfolio-form-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .portfolio-form-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .portfolio-form-card .form-control,
    .portfolio-form-card .form-select {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .portfolio-form-card .form-control::placeholder {
        color: #a69999;
    }
    .portfolio-form-card .form-control:focus,
    .portfolio-form-card .form-select:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .portfolio-form-card .form-control[type="file"] {
        padding: 8px 12px;
    }
    .portfolio-form-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Switch Unggulan & Pratinjau Foto */
    .mua-soft-box {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 12px 16px;
    }
    .mua-soft-box .form-check-input:checked {
        background-color: var(--mua-rose, #c9807c);
        border-color: var(--mua-rose, #c9807c);
    }
    .mua-soft-box .form-check-input:focus {
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .current-photo-thumb {
        width: 68px;
        height: 68px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #e2d7d0;
        flex-shrink: 0;
    }

    /* Footer Tombol Rata Kanan */
    .portfolio-footer-actions {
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

@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" style="max-width: 860px;">
        <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="portfolio-form-card">
    <div class="row g-3 g-md-4">
        {{-- Baris 1: Judul Look & Kategori --}}
        <div class="col-12 col-md-6">
            <label for="title" class="form-label">Judul Look / Portofolio</label>
            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title', $portfolio->title ?? '') }}"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="Contoh: Wisuda Soft Glam"
                   required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="category" class="form-label">Kategori</label>
            <input type="text"
                   id="category"
                   name="category"
                   list="portfolioCategorySuggestions"
                   value="{{ old('category', $portfolio->category ?? '') }}"
                   class="form-control @error('category') is-invalid @enderror"
                   placeholder="Contoh: Wisuda / Lamaran atau Adat / Akad"
                   required>
            <datalist id="portfolioCategorySuggestions">
                <option value="Adat / Akad">
                <option value="Wisuda / Lamaran">
                <option value="Event / Tari / Karnaval">
                <option value="Kelas Makeup">
            </datalist>
            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Baris 2: Posisi Fokus Foto & Foto Hasil Riasan --}}
        <div class="col-12 col-md-6">
            <label for="focus_position" class="form-label">Posisi Fokus Foto</label>
            <select id="focus_position"
                    name="focus_position"
                    class="form-select @error('focus_position') is-invalid @enderror">
                <option value="50% 15%" {{ $currentFocus === '50% 15%' ? 'selected' : '' }}>Atas Wajah (50% 15%)</option>
                <option value="50% 25%" {{ $currentFocus === '50% 25%' ? 'selected' : '' }}>Tengah Atas / Portrait (50% 25%)</option>
                <option value="50% 50%" {{ $currentFocus === '50% 50%' ? 'selected' : '' }}>Tengah (50% 50%)</option>
            </select>
            <div class="form-text">Menentukan titik fokus crop wajah pada kartu galeri.</div>
            @error('focus_position')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-12 col-md-6">
            <label for="image" class="form-label">
                {{ $portfolio ? 'Ganti Foto Hasil Riasan' : 'Foto Hasil Riasan' }}
                @if ($portfolio)
                    <span class="label-opt">(Opsional)</span>
                @endif
            </label>
            <input type="file"
                   id="image"
                   name="image"
                   accept=".jpg,.jpeg,.png,.webp"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">Format JPG, JPEG, PNG, atau WEBP (maks. 4 MB).</div>
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Kotak Pratinjau Foto (Muncul jika sedang edit atau saat foto baru dipilih) --}}
        <div class="col-12 {{ $previewUrl === '' ? 'd-none' : '' }}" id="portfolioPreviewBox">
            <div class="mua-soft-box d-flex align-items-center gap-3">
                <img src="{{ $previewUrl }}"
                     id="portfolioPreviewImg"
                     alt="Preview {{ $portfolio->title ?? 'Portofolio' }}"
                     class="current-photo-thumb"
                     style="object-position: {{ $currentFocus }};">
                <div>
                    <div class="fw-semibold" id="portfolioPreviewTitle" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a);">
                        Foto Hasil Riasan Saat Ini
                    </div>
                    <div class="text-muted" id="portfolioPreviewDesc" style="font-size: 13px;">
                        Biarkan kolom file kosong jika tidak ingin mengganti foto.
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 3: Toggle Unggulan --}}
        <div class="col-12">
            <div class="mua-soft-box d-flex align-items-center justify-content-between gap-3">
                <div>
                    <label class="fw-semibold mb-0 d-block" for="is_featured" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a); cursor: pointer;">
                        Tampilkan sebagai Look Unggulan
                    </label>
                    <div class="text-muted" style="font-size: 12.5px;">
                        Look unggulan akan diprioritaskan tampil pada halaman beranda.
                    </div>
                </div>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="is_featured"
                           name="is_featured"
                           value="1"
                           style="width: 2.6em; height: 1.35em; cursor: pointer;"
                           {{ old('is_featured', $portfolio->is_featured ?? false) ? 'checked' : '' }}>
                </div>
            </div>
        </div>

        {{-- Baris 4: Deskripsi / Catatan Look --}}
        <div class="col-12">
            <label for="description" class="form-label">
                Deskripsi / Catatan Look <span class="label-opt">(Opsional)</span>
            </label>
            <textarea id="description"
                      name="description"
                      rows="4"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Detail look, nuansa warna, atau catatan acara...">{{ old('description', $portfolio->description ?? '') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Footer Tombol Rata Kanan --}}
    <div class="portfolio-footer-actions">
        <a href="{{ route('admin.portfolios.index') }}" class="btn btn-mua-cancel">Batal</a>
        <button type="submit" class="btn btn-mua-save">
            {{ $submitLabel ?? (isset($portfolio) && $portfolio->exists ? 'Simpan Perubahan' : 'Simpan Portofolio') }}
        </button>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageInput   = document.getElementById('image');
    const focusSelect  = document.getElementById('focus_position');
    const previewBox   = document.getElementById('portfolioPreviewBox');
    const previewImg   = document.getElementById('portfolioPreviewImg');
    const previewTitle = document.getElementById('portfolioPreviewTitle');
    const previewDesc  = document.getElementById('portfolioPreviewDesc');
    const MAX_BYTES    = 4 * 1024 * 1024; // 4 MB

    // Ubah posisi crop pratinjau secara langsung saat dropdown Posisi Fokus diubah
    focusSelect?.addEventListener('change', function () {
        if (previewImg) {
            previewImg.style.objectPosition = this.value;
        }
    });

    // Validasi ukuran & tampilkan pratinjau langsung saat file foto dipilih
    imageInput?.addEventListener('change', function () {
        if (!this.files.length) return;
        const file = this.files[0];

        if (file.size > MAX_BYTES) {
            alert(`Ukuran file "${file.name}" melebihi 4 MB.`);
            this.value = '';
            return;
        }

        if (previewImg && previewBox) {
            previewImg.src = URL.createObjectURL(file);
            previewImg.style.objectPosition = focusSelect ? focusSelect.value : '50% 25%';
            previewBox.classList.remove('d-none');
            if (previewTitle) previewTitle.textContent = 'Pratinjau Foto Baru';
            if (previewDesc) previewDesc.textContent = `${file.name} siap diunggah.`;
        }
    });
});
</script>
@endpush