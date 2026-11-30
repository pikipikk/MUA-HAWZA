@extends('layouts.admin')

@section('title', 'Brand')
@section('page-title', 'Brand Makeup')
@section('page-subtitle', 'Kelola brand yang dipakai dan tampil di halaman beranda')

@section('content')
<div class="rounded-3xl border border-[#F2C9C4] bg-white shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F2C9C4]/70 px-6 py-5">
        <h3 class="font-display text-2xl font-bold text-[#3B2A2A]">Daftar Brand</h3>
        <a href="{{ route('admin.brands.create') }}"
           class="rounded-full bg-[#C9807C] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#3B2A2A]">+ Tambah Brand</a>
    </div>

    @if ($brands->isEmpty())
        <div class="p-10 text-center text-sm text-[#3B2A2A]/60">Belum ada brand. Klik “Tambah Brand” untuk menambahkan.</div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#FDF4F2] text-left text-xs uppercase tracking-wider text-[#3B2A2A]/60">
                    <tr>
                        <th class="px-6 py-3">Logo</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F2C9C4]/50">
                    @foreach ($brands as $brand)
                        <tr>
                            <td class="px-6 py-3">
                                @if ($brand->logo)
                                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" class="h-12 w-12 rounded-lg border border-[#F2C9C4] object-contain p-1">
                                @else
                                    <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-[#F2C9C4]/50 text-xs text-[#3B2A2A]/50">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 font-semibold">{{ $brand->name }}</td>
                            <td class="px-6 py-3 text-[#3B2A2A]/70">{{ \Illuminate\Support\Str::limit($brand->description, 60) }}</td>
                            <td class="px-6 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.brands.edit', $brand) }}"
                                       class="rounded-full border border-[#B8935A]/50 px-4 py-1.5 text-xs font-semibold text-[#B8935A] transition hover:bg-[#B8935A] hover:text-white">Edit</a>
                                    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}"
                                          onsubmit="return confirm('Hapus brand {{ addslashes($brand->name) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="rounded-full border border-[#C9807C]/60 px-4 py-1.5 text-xs font-semibold text-[#C9807C] transition hover:bg-[#C9807C] hover:text-white">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $brands->links() }}</div>
    @endif
</div>
@endsection
