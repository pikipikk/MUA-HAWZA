@extends('layouts.admin')

@section('title', 'Ongkos Transport')
@section('page-title', 'Ongkos Transport')
@section('page-subtitle', 'Kelola biaya transport berdasarkan area atau jarak')

@section('content')
<div class="rounded-3xl border border-[#F2C9C4] bg-white shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 border-b border-[#F2C9C4]/70">
        <div>
            <h2 class="font-display text-2xl font-bold text-[#3B2A2A]">Daftar Area</h2>
            <p class="text-xs text-[#3B2A2A]/60">{{ $fees->count() }} zona biaya transport</p>
        </div>
        <a href="{{ route('admin.transport-fees.create') }}"
           class="inline-flex items-center gap-2 rounded-full bg-[#C9807C] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#b56d69]">
            + Tambah Area
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FDF4F2] text-[11px] uppercase tracking-wider text-[#3B2A2A]/70">
                <tr>
                    <th class="px-6 py-3.5 font-semibold">Area</th>
                    <th class="px-6 py-3.5 font-semibold text-right">Biaya</th>
                    <th class="px-6 py-3.5 font-semibold">Keterangan</th>
                    <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F2C9C4]/50">
                @forelse ($fees as $f)
                    <tr class="hover:bg-[#FDF4F2]/50 transition">
                        <td class="px-6 py-4 font-semibold text-[#3B2A2A]">{{ $f->area }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            @if ($f->fee > 0)
                                <span class="font-semibold text-[#3B2A2A]">{{ $f->fee_formatted }}</span>
                            @else
                                <span class="inline-flex rounded-full border border-[#B8935A]/40 bg-[#B8935A]/10 px-3 py-1 text-xs font-semibold text-[#B8935A]">Gratis</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-[#3B2A2A]/70">{{ $f->notes ?: '-' }}</td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.transport-fees.edit', $f) }}"
                               class="inline-flex rounded-full border border-[#F2C9C4] bg-white px-4 py-1.5 text-xs font-semibold text-[#3B2A2A] transition hover:border-[#C9807C] hover:text-[#C9807C]">Edit</a>
                            <form method="POST" action="{{ route('admin.transport-fees.destroy', $f) }}" class="inline"
                                  onsubmit="return confirm('Hapus area ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-full border border-[#C9807C]/60 bg-[#F2C9C4]/30 px-4 py-1.5 text-xs font-semibold text-[#C9807C] transition hover:bg-[#C9807C] hover:text-white">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-sm text-[#3B2A2A]/60">Belum ada data biaya transport.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
