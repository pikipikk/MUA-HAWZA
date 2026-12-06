@push('styles')
<style>
    .tf-form-card {
        max-width: 820px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid #efe7e3;
        box-shadow: 0 4px 20px rgba(59, 42, 42, 0.04);
        padding: 24px;
    }
    @media (min-width: 576px) {
        .tf-form-card { padding: 32px 36px; }
    }

    .tf-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: var(--mua-espresso, #3b2a2a);
    }
    .tf-label-opt {
        font-weight: 500;
        color: #7d6d6d;
    }

    .tf-input {
        display: block;
        width: 100%;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: 14px;
        color: var(--mua-espresso, #3b2a2a);
        background: #ffffff;
        border: 1px solid #dfd8d4;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .tf-input::placeholder {
        color: #a69999;
    }
    .tf-input:focus {
        outline: 0;
        border-color: var(--mua-rose, #c9807c);
        box-shadow: 0 0 0 3px rgba(201, 128, 124, 0.16);
    }
    .tf-input.is-error {
        border-color: #dc3545;
    }

    .tf-help {
        margin: 6px 0 0;
        font-size: 12px;
        color: #7d6d6d;
    }
    .tf-error {
        margin: 6px 0 0;
        font-size: 12px;
        color: #dc3545;
    }

    .tf-footer-actions {
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #eee6e2;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
    }

    .tf-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 26px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        color: var(--mua-espresso, #3b2a2a);
        background: #ffffff;
        border: 1px solid #cfc7c3;
        transition: all .2s ease;
    }
    .tf-btn-cancel:hover {
        background: #faf6f4;
        border-color: var(--mua-espresso, #3b2a2a);
        color: var(--mua-espresso, #3b2a2a);
    }

    .tf-btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: 10px 28px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        color: #ffffff;
        background: var(--mua-rose, #c9807c);
        border: 1px solid var(--mua-rose, #c9807c);
        transition: all .2s ease;
    }
    .tf-btn-save:hover {
        background: #b56d69;
        border-color: #b56d69;
    }
</style>
@endpush

<div class="row g-3 g-md-4">
    <div class="col-12 col-md-6">
        <label for="area" class="tf-label">Area / Jarak</label>
        <input type="text" id="area" name="area" value="{{ old('area', $fee->area ?? '') }}" required
               placeholder="Contoh: 5–10 km atau Dalam Kota" class="tf-input {{ $errors->has('area') ? 'is-error' : '' }}">
        @error('area')<p class="tf-error">{{ $message }}</p>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="fee" class="tf-label">Biaya (Rp)</label>
        <input type="number" id="fee" name="fee" min="0" step="1000" inputmode="numeric"
               value="{{ old('fee', $fee->fee ?? '') }}" required
               placeholder="25000" class="tf-input {{ $errors->has('fee') ? 'is-error' : '' }}">
        <p class="tf-help">Isi 0 jika area tersebut gratis biaya transport.</p>
        @error('fee')<p class="tf-error">{{ $message }}</p>@enderror
    </div>

    <div class="col-12">
        <label for="notes" class="tf-label">Keterangan Singkat <span class="tf-label-opt">(Opsional)</span></label>
        <textarea id="notes" name="notes" rows="3"
                  placeholder="Contoh: Konfirmasi titik lokasi via WhatsApp sebelum hari acara."
                  class="tf-input {{ $errors->has('notes') ? 'is-error' : '' }}">{{ old('notes', $fee->notes ?? '') }}</textarea>
        @error('notes')<p class="tf-error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="tf-footer-actions">
    <a href="{{ route('admin.transport-fees.index') }}" class="tf-btn-cancel">Batal</a>
    <button type="submit" class="tf-btn-save">
        {{ isset($fee) && $fee->exists ? 'Simpan Perubahan' : 'Simpan Biaya' }}
    </button>
</div>