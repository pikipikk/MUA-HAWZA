@php
    $input = 'w-full rounded-xl border border-[#F2C9C4] bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:border-[#C9807C] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]';
    $inputError = 'w-full rounded-xl border border-[#C9807C] bg-[#FDF4F2]/50 px-4 py-3 text-sm text-[#3B2A2A] placeholder-[#3B2A2A]/40 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]';
    $label = 'block text-xs font-semibold uppercase tracking-wider text-[#3B2A2A] mb-2';
@endphp

<div class="grid grid-cols-1 md:grid-cols-12 gap-5">
    <div class="md:col-span-8">
        <label for="name" class="{{ $label }}">Nama layanan</label>
        <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required
               placeholder="Contoh: Makeup Wisuda" class="{{ $errors->has('name') ? $inputError : $input }}">
        @error('name')<p class="mt-1.5 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-4">
        <label for="category" class="{{ $label }}">Kategori</label>
        <input type="text" id="category" name="category" list="categoryList" value="{{ old('category', $service->category ?? '') }}" required
               placeholder="Wisuda, Pesta, Pernikahan" class="{{ $errors->has('category') ? $inputError : $input }}">
        <datalist id="categoryList">
            @foreach (['Wisuda', 'Pesta', 'Pernikahan', 'Photoshoot'] as $c)
                <option value="{{ $c }}">
            @endforeach
        </datalist>
        @error('category')<p class="mt-1.5 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-4">
        <label for="price" class="{{ $label }}">Harga (Rp)</label>
        <input type="number" id="price" name="price" min="0" step="1000" value="{{ old('price', $service->price ?? '') }}" required
               placeholder="250000" class="{{ $errors->has('price') ? $inputError : $input }}">
        @error('price')<p class="mt-1.5 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-8">
        <label for="image" class="{{ $label }}">Gambar</label>
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
               class="block w-full rounded-xl border border-[#F2C9C4] bg-[#FDF4F2]/50 text-sm text-[#3B2A2A] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#3B2A2A] file:px-4 file:py-3 file:text-xs file:font-semibold file:text-[#FDF4F2] hover:file:bg-[#C9807C]">
        <p class="mt-1.5 text-xs text-[#3B2A2A]/55">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
        @error('image')<p class="mt-1 text-xs text-[#C9807C]">{{ $message }}</p>@enderror

        @if (! empty($service->image))
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" class="h-16 w-16 rounded-xl border border-[#F2C9C4] object-cover">
                <span class="text-xs text-[#3B2A2A]/60">Gambar saat ini. Pilih file baru jika ingin menggantinya.</span>
            </div>
        @endif
    </div>

    <div class="md:col-span-12">
        <label for="description" class="{{ $label }}">Deskripsi</label>
        <textarea id="description" name="description" rows="4" placeholder="Jelaskan isi paket, durasi, atau hal yang sudah termasuk"
                  class="{{ $errors->has('description') ? $inputError : $input }}">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')<p class="mt-1.5 text-xs text-[#C9807C]">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-8 flex flex-wrap items-center gap-3">
    <button type="submit" class="rounded-full bg-[#C9807C] px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#b56d69] focus:outline-none focus:ring-2 focus:ring-[#B8935A] focus:ring-offset-2">
        Simpan layanan
    </button>
    <a href="{{ route('admin.services.index') }}" class="rounded-full border border-[#F2C9C4] bg-white px-6 py-3 text-sm font-semibold text-[#3B2A2A]/80 transition hover:border-[#C9807C] hover:text-[#C9807C]">
        Batal
    </a>
</div>
