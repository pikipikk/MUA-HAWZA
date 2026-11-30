@push('styles')
<style>
    .tf-form-card { max-width: 768px; border-radius: 24px; background: #fff; border: 1px solid var(--mua-blush); box-shadow: 0 1px 3px rgba(0,0,0,.08); padding: 20px; }
    @media (min-width: 576px) { .tf-form-card { padding: 32px; } }
    .tf-label { display: block; margin-bottom: 8px; font-size: 12px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--mua-espresso); }
    .tf-label-opt { text-transform: none; font-weight: 400; letter-spacing: 0; color: rgba(59,42,42,.5); }
    .tf-input {
        display: block; width: 100%; border-radius: 12px; padding: 12px 16px; font-size: 14px;
        color: var(--mua-espresso); background: rgba(253,244,242,.5); border: 1px solid var(--mua-blush);
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    }
    .tf-input::placeholder { color: rgba(59,42,42,.4); }
    .tf-input:focus { outline: 0; background: #fff; border-color: var(--mua-rose); box-shadow: 0 0 0 .25rem rgba(242,201,196,.7); }
    .tf-input.is-error { border-color: var(--mua-rose); }
    .tf-help { margin: 6px 0 0; font-size: 12px; color: rgba(59,42,42,.55); }
    .tf-error { margin: 6px 0 0; font-size: 12px; color: var(--mua-rose); }
    .tf-btn-save {
        display: block; border-radius: 999px; padding: 12px 28px; font-size: 14px; font-weight: 600; cursor: pointer;
        color: #fff; background: var(--mua-rose); border: 1px solid var(--mua-rose); box-shadow: 0 1px 3px rgba(0,0,0,.12);
        transition: all .2s ease; text-align: center;
    }
    .tf-btn-save:hover { background: #b56d69; border-color: #b56d69; }
    .tf-btn-save:focus-visible { outline: 0; box-shadow: 0 0 0 2px var(--mua-cream), 0 0 0 4px var(--mua-gold); }
    .tf-btn-cancel {
        display: block; border-radius: 999px; padding: 12px 24px; font-size: 14px; font-weight: 600; text-decoration: none; text-align: center;
        color: rgba(59,42,42,.8); background: #fff; border: 1px solid var(--mua-blush); transition: all .2s ease;
    }
    .tf-btn-cancel:hover { border-color: var(--mua-rose); color: var(--mua-rose); }
</style>
@endpush

<div class="row g-3 g-md-4">
    <div class="col-12 col-md-8">
        <label for="area" class="tf-label">Area / jarak</label>
        <input type="text" id="area" name="area" value="{{ old('area', $fee->area ?? '') }}" required
               placeholder="Contoh: 5-10 km" class="tf-input {{ $errors->has('area') ? 'is-error' : '' }}">
        @error('area')<p class="tf-error">{{ $message }}</p>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="fee" class="tf-label">Biaya (Rp)</label>
        <input type="number" id="fee" name="fee" min="0" step="1000" inputmode="numeric" value="{{ old('fee', $fee->fee ?? '') }}" required
               placeholder="25000" class="tf-input {{ $errors->has('fee') ? 'is-error' : '' }}">
        <p class="tf-help">Isi 0 untuk gratis transport.</p>
        @error('fee')<p class="tf-error">{{ $message }}</p>@enderror
    </div>

    <div class="col-12">
        <label for="notes" class="tf-label">Keterangan <span class="tf-label-opt">(opsional)</span></label>
        <input type="text" id="notes" name="notes" value="{{ old('notes', $fee->notes ?? '') }}"
               placeholder="Contoh: konfirmasi via WhatsApp" class="tf-input {{ $errors->has('notes') ? 'is-error' : '' }}">
        @error('notes')<p class="tf-error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-3 mt-4 mt-sm-5">
    <button type="submit" class="tf-btn-save">Simpan biaya</button>
    <a href="{{ route('admin.transport-fees.index') }}" class="tf-btn-cancel">Batal</a>
</div>