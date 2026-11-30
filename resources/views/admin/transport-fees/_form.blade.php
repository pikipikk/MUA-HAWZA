@php
    $input = 'w-full rounded-xl border border-[#F2C9C4] bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]';
    $inputError = 'w-full rounded-xl border border-[#C9807C] bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]';
    $label = 'block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-2';
@endphp

<div class="grid grid-cols-1 md:grid-cols-12 gap-5">
    <div class="md:col-span-8">
        <label for="area" class="{{ $label }}">Area / jarak</label>
        <input type="text" id="area" name="area" value="{{ old('area', $fee->area ?? '') }}" required
               placeholder="Contoh: 5-10 km" class="{{ $errors->has('area') ? $inputError : $input }}">
        @error('area')<p class="mt-1.5 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-4">
        <label for="fee" class="{{ $label }}">Biaya (Rp)</label>
        <input type="number" id="fee" name="fee" min="0" step="1000" value="{{ old('fee', $fee->fee ?? '') }}" required
               placeholder="25000" class="{{ $errors->has('fee') ? $inputError : $input }}">
        <p class="mt-1.5 text-xs text-[#3B2A2A]/55">Isi 0 untuk gratis transport.</p>
        @error('fee')<p class="mt-1 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-12">
        <label for="notes" class="{{ $label }}">Keterangan <span class="normal-case font-normal tracking-normal text-[#3B2A2A]/50">(opsional)</span></label>
        <input type="text" id="notes" name="notes" value="{{ old('notes', $fee->notes ?? '') }}"
               placeholder="Contoh: konfirmasi via WhatsApp" class="{{ $errors->has('notes') ? $inputError : $input }}">
        @error('notes')<p class="mt-1.5 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-8 flex flex-wrap items-center gap-3">
    <button type="submit" class="rounded-full bg-[#C9807C] px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69] focus:outline-none focus:ring-2 focus:ring-[#B8935A] focus:ring-offset-2">
        Simpan biaya
    </button>
    <a href="{{ route('admin.transport-fees.index') }}" class="rounded-full border border-[#F2C9C4] bg-white px-6 py-3 text-sm font-semibold text-[#3B2A2A]/80 transition hover:border-[#C9807C] hover:text-[#C9807C]">
        Batal
    </a>
</div>
