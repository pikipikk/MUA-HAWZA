@extends('layouts.admin')

@section('title', 'Layanan Makeup')
@section('page-title', 'Layanan Makeup')
@section('page-subtitle', 'Kelola paket, harga, dan gambar layanan')

@section('content')
<div class="rounded-3xl border border-[#F2C9C4] bg-white shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b border-[#F2C9C4]/70">
        <div>
            <h2 class="font-display text-2xl font-bold text-[#3B2A2A]">Daftar Layanan</h2>
            <p class="text-xs text-[#3B2A2A]/60">{{ $services->count() }} layanan tersedia di katalog</p>
        </div>
        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-[#C9807C] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
            + Tambah Layanan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FDF4F2] text-[11px] uppercase tracking-wider text-[#3B2A2A]/70">
                <tr>
                    <th class="px-6 py-3.5 font-semibold">Layanan</th>
                    <th class="px-6 py-3.5 font-semibold">Kategori</th>
                    <th class="px-6 py-3.5 font-semibold text-right">Harga</th>
                    <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F2C9C4]/50">
                @forelse ($services as $s)
                    <tr class="hover:bg-[#FDF4F2]/50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                @if ($s->image_url)
                                    <img src="{{ $s->image_url }}" alt="{{ $s->name }}" class="h-14 w-14 shrink-0 rounded-xl border border-[#F2C9C4] object-cover">
                                @else
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-[#F2C9C4] bg-[#F2C9C4]/40 font-display text-xl font-bold text-[#C9807C]">{{ strtoupper(substr($s->name, 0, 1)) }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#3B2A2A]">{{ $s->name }}</p>
                                    <p class="text-xs text-[#3B2A2A]/60 line-clamp-1 max-w-xs">{{ $s->description ?: 'Belum ada deskripsi' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex rounded-full border border-[#B8935A]/40 bg-[#B8935A]/10 px-3 py-1 text-xs font-semibold text-[#B8935A]">{{ $s->category }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-semibold text-[#3B2A2A] whitespace-nowrap">{{ $s->price_formatted }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.services.edit', $s) }}"
                               class="inline-flex rounded-full border border-[#F2C9C4] bg-white px-4 py-1.5 text-xs font-semibold text-[#3B2A2A] transition hover:border-[#C9807C] hover:text-[#C9807C]">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $s) }}" class="inline"
                                  onsubmit="return confirm('Hapus layanan {{ e($s->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-full border border-[#C9807C]/60 bg-[#F2C9C4]/30 px-4 py-1.5 text-xs font-semibold text-[#C9807C] transition hover:bg-[#C9807C] hover:text-white">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-[#3B2A2A]/60">Belum ada layanan. Klik "Tambah Layanan" untuk memulai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
