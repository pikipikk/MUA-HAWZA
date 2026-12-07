@php
    $brand = $brand ?? null;
    $logoUrl = !empty($brand?->logo) ? asset($brand->logo) : '';
@endphp

@push('styles')
<style>
    .brand-form-card {
        width: 100%;
        max-width: 1140px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 28px;
    }
    @media (min-width: 576px) {
        .brand-form-card { padding: 36px 42px; }
    }

    /* Hilangkan efek double-card jika pembungkus luar di create/edit masih memakai .card atau kolom sempit */
    .card:has(> .card-body > .brand-form-card),
    .card:has(> .brand-form-card) {
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        max-width: 100% !important;
    }
    .card:has(> .card-body > .brand-form-card) > .card-body {
        padding: 0 !important;
    }
    [class*="col-"]:has(.brand-form-card) {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
    }

    .brand-section-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--mua-espresso, #3b2a2a);
        margin-bottom: 4px;
    }
    .brand-section-sub {
        font-size: 13.5px;
        color: #7d6d6d;
        margin-bottom: 22px;
    }

    .brand-form-card .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        text-transform: none;
        letter-spacing: 0;
        color: var(--mua-espresso, #3b2a2a);
    }
    .brand-form-card .label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .brand-form-card .form-control {
        border-radius: 10px;
        border: 1px solid #dfd8d4;
        background-color: #ffffff;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .brand-form-card .form-control::placeholder {
        color: #a69999;
    }
    .brand-form-card .form-control:focus {
        background-color: #ffffff;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .brand-form-card .form-control[type="file"] {
        padding: 8px 12px;
    }
    .brand-form-card .form-text {
        font-size: 12px;
        color: #7d6d6d;
        margin-top: 6px;
    }

    /* Kotak Pratinjau Logo */
    .mua-soft-box {
        background-color: #faf5f0;
        border: 1px solid #ebe2dc;
        border-radius: 14px;
        padding: 12px 16px;
    }
    .brand-logo-thumb {
        width: 68px;
        height: 68px;
        border-radius: 10px;
        object-fit: contain;
        background-color: #ffffff;
        padding: 6px;
        border: 1px solid #e2d7d0;
        flex-shrink: 0;
    }

    /* Footer Tombol Rata Kanan */
    .brand-footer-actions {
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
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" style="width: 100%; max-width: 1140px;">
        <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="brand-form-card">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <h3 class="brand-section-title">Informasi Brand</h3>
    <p class="brand-section-sub">Masukkan nama brand kosmetik, deskripsi singkat, dan logo resmi.</p>

    <div class="row g-3 g-md-4">
        {{-- Nama Brand --}}
        <div class="col-12 col-md-6">
            <label for="name" class="form-label">Nama Brand</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $brand?->name) }}"
                   placeholder="Contoh: MAC Cosmetics, Make Over, Wardah"
                   required
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Upload Logo --}}
        <div class="col-12 col-md-6">
            <label for="logo" class="form-label">
                {{ $logoUrl !== '' ? 'Ganti Logo Brand' : 'Logo Brand' }}
                <span class="label-opt">(Opsional)</span>
            </label>
            <input type="file"
                   id="logo"
                   name="logo"
                   accept="image/png,image/jpeg,image/webp"
                   class="form-control @error('logo') is-invalid @enderror">
            <div class="form-text">Format JPG, PNG, atau WEBP (maks. 2 MB).</div>
            @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Kotak Pratinjau Logo --}}
        <div class="col-12 {{ $logoUrl === '' ? 'd-none' : '' }}" id="brandLogoPreviewBox">
            <div class="mua-soft-box d-flex align-items-center gap-3">
                <img src="{{ $logoUrl }}"
                     id="brandLogoPreviewImg"
                     alt="Logo {{ $brand?->name ?? 'Brand' }}"
                     class="brand-logo-thumb">
                <div class="min-w-0">
                    <div class="fw-semibold" id="brandLogoPreviewTitle" style="font-size: 14px; color: var(--mua-espresso, #3b2a2a);">
                        Logo Brand Saat Ini
                    </div>
                    <div class="text-muted text-truncate" id="brandLogoPreviewDesc" style="font-size: 13px;">
                        Biarkan kolom file kosong jika tidak ingin mengganti logo.
                    </div>
                </div>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="col-12">
            <label for="description" class="form-label">
                Deskripsi <span class="label-opt">(Opsional)</span>
            </label>
            <textarea id="description"
                      name="description"
                      rows="4"
                      placeholder="Jelaskan keunggulan produk atau kategori kosmetik yang digunakan..."
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $brand?->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    {{-- Footer Tombol --}}
    <div class="brand-footer-actions">
        <a href="{{ route('admin.brands.index') }}" class="btn btn-mua-cancel">Batal</a>
        <button type="submit" class="btn btn-mua-save">
            {{ $brand && $brand->exists ? 'Simpan Perubahan' : 'Simpan Brand' }}
        </button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const logoInput    = document.getElementById('logo');
    const previewBox   = document.getElementById('brandLogoPreviewBox');
    const previewImg   = document.getElementById('brandLogoPreviewImg');
    const previewTitle = document.getElementById('brandLogoPreviewTitle');
    const previewDesc  = document.getElementById('brandLogoPreviewDesc');
    const MAX_BYTES    = 2 * 1024 * 1024; // 2 MB

    logoInput?.addEventListener('change', function () {
        if (!this.files.length) return;
        const file = this.files[0];

        if (file.size > MAX_BYTES) {
            alert(`Ukuran file "${file.name}" melebihi 2 MB.`);
            this.value = '';
            return;
        }

        if (previewImg && previewBox) {
            previewImg.src = URL.createObjectURL(file);
            previewBox.classList.remove('d-none');
            if (previewTitle) previewTitle.textContent = 'Pratinjau Logo Baru';
            if (previewDesc) previewDesc.textContent = `${file.name} siap diunggah.`;
        }
    });
});
</script>
@endpush