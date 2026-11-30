@extends('layouts.admin')

@section('title', 'Portofolio')
@section('page-title', 'Portofolio')
@section('page-subtitle', 'Kelola galeri hasil makeup')

@section('content')
<div class="rounded-3xl border border-[#F2C9C4] bg-white shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F2C9C4]/70 px-6 py-5">
        <h3 class="font-display text-2xl font-bold text-[#3B2A2A]">Galeri Portofolio</h3>
        <a href="{{ route('admin.portfolios.create') }}"
           class="rounded-full bg-[#C9807C] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#3B2A2A]">+ Tambah Portofolio</a>
    </div>

    @if ($portfolios->isEmpty())
        <div class="p-10 text-center text-sm text-[#3B2A2A]/60">Belum ada portofolio. Klik “Tambah Portofolio” untuk menambahkan.</div>
    @else
        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($portfolios as $portfolio)
                <div class="overflow-hidden rounded-2xl border border-[#F2C9C4] bg-[#FDF4F2]">
                    <img src="{{ asset($portfolio->image) }}" alt="{{ $portfolio->title }}" class="aspect-square w-full object-cover">
                    <div class="p-4">
                        <p class="font-semibold text-[#3B2A2A]">{{ $portfolio->title }}</p>
                        <p class="mt-1 text-xs text-[#3B2A2A]/65">{{ \Illuminate\Support\Str::limit($portfolio->description, 70) }}</p>
                        <div class="mt-3 flex items-center gap-2">
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}"
                               class="rounded-full border border-[#B8935A]/50 px-4 py-1.5 text-xs font-semibold text-[#B8935A] transition hover:bg-[#B8935A] hover:text-white">Edit</a>
                            <form method="POST" action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                  onsubmit="return confirm('Hapus portofolio {{ addslashes($portfolio->title) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="rounded-full border border-[#C9807C]/60 px-4 py-1.5 text-xs font-semibold text-[#C9807C] transition hover:bg-[#C9807C] hover:text-white">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="px-6 pb-4">{{ $portfolios->links() }}</div>
    @endif
</div>
@endsection
