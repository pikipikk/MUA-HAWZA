{{-- Pemilik: P3. Variabel: $action, $method (POST|PUT), $portfolio (opsional) --}}
@php $portfolio = $portfolio ?? null; @endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div>
        <label for="title" class="block text-sm font-semibold text-[#3B2A2A]">Judul <span class="text-[#C9807C]">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $portfolio?->title) }}" required
               class="mt-2 w-full rounded-xl border border-[#F2C9C4] bg-white px-4 py-2.5 text-sm focus:border-[#C9807C] focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">
        @error('title') <p class="mt-1.5 text-xs font-medium text-[#C9807C]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-[#3B2A2A]">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="mt-2 w-full rounded-xl border border-[#F2C9C4] bg-white px-4 py-2.5 text-sm focus:border-[#C9807C] focus:outline-none focus:ring-2 focus:ring-[#F2C9C4]">{{ old('description', $portfolio?->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-xs font-medium text-[#C9807C]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-semibold text-[#3B2A2A]">
            Gambar @if (! $portfolio) <span class="text-[#C9807C]">*</span> @endif
        </label>
        @if ($portfolio?->image)
            <img src="{{ asset($portfolio->image) }}" alt="{{ $portfolio->title }}"
                 class="mt-2 h-32 w-32 rounded-xl border border-[#F2C9C4] object-cover">
            <p class="mt-1 text-xs text-[#3B2A2A]/60">Kosongkan jika tidak ingin mengganti gambar.</p>
        @endif
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp" @if (! $portfolio) required @endif
               class="mt-2 block w-full text-sm text-[#3B2A2A] file:mr-4 file:rounded-full file:border-0 file:bg-[#F2C9C4] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#3B2A2A] hover:file:bg-[#C9807C] hover:file:text-white">
        <p class="mt-1 text-xs text-[#3B2A2A]/60">JPG, PNG, atau WEBP. Maksimal 3 MB.</p>
        @error('image') <p class="mt-1.5 text-xs font-medium text-[#C9807C]">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="rounded-full bg-[#C9807C] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#3B2A2A]">Simpan</button>
        <a href="{{ route('admin.portfolios.index') }}" class="rounded-full border border-[#F2C9C4] px-6 py-2.5 text-sm font-semibold text-[#3B2A2A] transition hover:bg-[#F2C9C4]/40">Batal</a>
    </div>
</form>
