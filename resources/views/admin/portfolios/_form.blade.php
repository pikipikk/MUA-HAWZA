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

@if ($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
        <div class="fw-semibold mb-1">Periksa kembali inputan berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-md-6">
        <label for="title" class="form-label fw-semibold">Judul Look / Portofolio <span class="text-danger">*</span></label>
        <input type="text"
               id="title"
               name="title"
               value="{{ old('title', $portfolio->title ?? '') }}"
               class="form-control rounded-3 @error('title') is-invalid @enderror"
               placeholder="Contoh: Wisuda Soft Glam"
               required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <input type="text"
               id="category"
               name="category"
               list="portfolioCategorySuggestions"
               value="{{ old('category', $portfolio->category ?? '') }}"
               class="form-control rounded-3 @error('category') is-invalid @enderror"
               placeholder="Contoh: Wisuda / Lamaran atau Adat / Akad"
               required>
        <datalist id="portfolioCategorySuggestions">
            <option value="Adat / Akad">
            <option value="Wisuda / Lamaran">
            <option value="Event / Tari / Karnaval">
            <option value="Kelas Makeup">
        </datalist>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="focus_position" class="form-label fw-semibold">Posisi Fokus Foto (Object Position)</label>
        <select id="focus_position"
                name="focus_position"
                class="form-select rounded-3 @error('focus_position') is-invalid @enderror">
            <option value="50% 15%" {{ $currentFocus === '50% 15%' ? 'selected' : '' }}>Atas Wajah (50% 15%)</option>
            <option value="50% 25%" {{ $currentFocus === '50% 25%' ? 'selected' : '' }}>Tengah Atas / Portrait (50% 25%)</option>
            <option value="50% 50%" {{ $currentFocus === '50% 50%' ? 'selected' : '' }}>Tengah (50% 50%)</option>
        </select>
        @error('focus_position')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch pb-2">
            <input class="form-check-input"
                   type="checkbox"
                   role="switch"
                   id="is_featured"
                   name="is_featured"
                   value="1"
                   {{ old('is_featured', $portfolio->is_featured ?? false) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_featured">
                Tampilkan sebagai Look Unggulan
            </label>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Deskripsi / Catatan Look</label>
        <textarea id="description"
                  name="description"
                  rows="3"
                  class="form-control rounded-3 @error('description') is-invalid @enderror"
                  placeholder="Detail look, nuansa warna, atau catatan acara...">{{ old('description', $portfolio->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label fw-semibold">
            Foto Hasil Riasan {{ $portfolio ? '(Opsional jika tidak diganti)' : '' }}
        </label>
        <input type="file"
               id="image"
               name="image"
               accept=".jpg,.jpeg,.png,.webp"
               class="form-control rounded-3 @error('image') is-invalid @enderror">
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 4 MB.</div>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($previewUrl !== '')
            <div class="mt-3 d-flex align-items-center gap-3">
                <img src="{{ $previewUrl }}"
                     alt="Preview {{ $portfolio->title ?? 'Portofolio' }}"
                     class="rounded-3 border"
                     style="width: 84px; height: 84px; object-fit: cover; object-position: {{ $currentFocus }};">
                <div class="small text-muted">Foto saat ini</div>
            </div>
        @endif
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
    <button type="submit"
            class="btn rounded-pill px-4 py-2 fw-semibold text-white"
            style="background-color: var(--mua-rose); border-color: var(--mua-rose);">
        {{ $submitLabel ?? 'Simpan Portofolio' }}
    </button>
    <a href="{{ route('admin.portfolios.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
        Batal
    </a>
</div>