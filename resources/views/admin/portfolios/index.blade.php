@extends('layouts.admin')

@section('title', 'Portofolio')
@section('page-title', 'Portofolio')
@section('page-subtitle', 'Kelola galeri hasil makeup')

@section('content')
<div class="card border rounded-4 bg-white shadow-sm overflow-hidden" style="border-color: var(--mua-blush) !important;">
    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-4"
         style="border-bottom-color: rgba(242, 201, 196, 0.7) !important;">
        <h3 class="font-display fs-3 fw-bold mb-0" style="color: var(--mua-espresso);">Galeri Portofolio</h3>
        <a href="{{ route('admin.portfolios.create') }}"
           class="btn btn-sm rounded-pill px-4 py-2 fw-semibold text-white"
           style="background-color: var(--mua-rose); border-color: var(--mua-rose);">
            + Tambah Portofolio
        </a>
    </div>

    @if ($portfolios->isEmpty())
        <div class="card-body p-5 text-center small" style="color: rgba(59, 42, 42, 0.6);">
            Belum ada portofolio. Klik “Tambah Portofolio” untuk menambahkan.
        </div>
    @else
        <div class="card-body p-4">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                @foreach ($portfolios as $portfolio)
                    <div class="col">
                        <div class="card h-100 rounded-4 overflow-hidden border"
                             style="background-color: var(--mua-cream); border-color: var(--mua-blush) !important;">
                            <img src="{{ asset($portfolio->image) }}"
                                 alt="{{ $portfolio->title }}"
                                 class="card-img-top object-fit-cover ratio ratio-1x1"
                                 style="aspect-ratio: 1 / 1;">
                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div>
                                    <h4 class="fw-semibold fs-6 mb-1" style="color: var(--mua-espresso);">
                                        {{ $portfolio->title }}
                                    </h4>
                                    <p class="small mb-3" style="color: rgba(59, 42, 42, 0.65);">
                                        {{ \Illuminate\Support\Str::limit($portfolio->description, 70) }}
                                    </p>
                                </div>
                                <div class="d-flex align-items-center gap-2 pt-1">
                                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                       class="btn btn-sm rounded-pill px-3 py-1 fw-semibold"
                                       style="border-color: rgba(184, 147, 90, 0.5); color: var(--mua-gold);">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                          class="m-0"
                                          onsubmit="return confirm('Hapus portofolio {{ addslashes($portfolio->title) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm rounded-pill px-3 py-1 fw-semibold"
                                                style="border-color: rgba(201, 128, 124, 0.6); color: var(--mua-rose);">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($portfolios->hasPages())
                <div class="mt-4">
                    {{ $portfolios->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection