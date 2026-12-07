@extends('layouts.admin')

@section('title', 'Kelola Portofolio')
@section('page-title', 'Portofolio')
@section('page-subtitle', 'Kelola look riasan dan dokumentasi yang tampil di halaman portofolio & beranda')

@push('styles')
<style>
    .prt-card      { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); border-radius:1.5rem; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.06); }
    .prt-head      { border-bottom:1px solid rgba(242,201,196,.7); }
    .prt-title     { font-family:'Cormorant Garamond', Georgia, serif; font-weight:700; color:var(--mua-espresso, #3B2A2A); }
    .prt-muted     { color:rgba(59,42,42,.6); }
    .prt-table thead th { background:var(--mua-cream, #FDF4F2); color:rgba(59,42,42,.7); font-size:11px; text-transform:uppercase; letter-spacing:.08em; font-weight:600; border-bottom:0; padding:.9rem 1.5rem; white-space:nowrap; }
    .prt-table tbody td { padding:1rem 1.5rem; vertical-align:middle; border-color:rgba(242,201,196,.5); color:var(--mua-espresso, #3B2A2A); }
    .prt-table tbody tr:hover > * { background-color:rgba(253,244,242,.6); }
    .prt-thumb     { width:56px; height:56px; flex-shrink:0; border-radius:.75rem; border:1px solid var(--mua-blush, #F2C9C4); object-fit:cover; }
    .prt-thumb-ph  { display:flex; align-items:center; justify-content:center; background:rgba(242,201,196,.4); color:var(--mua-rose, #C9807C); font-family:'Cormorant Garamond', Georgia, serif; font-size:1.25rem; font-weight:700; }
    .prt-desc      { max-width:22rem; font-size:.75rem; display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; overflow:hidden; }
    .prt-badge     { display:inline-block; border:1px solid rgba(184,147,90,.4); background:rgba(184,147,90,.1); color:var(--mua-gold, #B8935A); border-radius:999px; padding:.25rem .75rem; font-size:.75rem; font-weight:600; }
    .btn-mua       { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; border-radius:999px; font-weight:600; font-size:.75rem; padding:.6rem 1.25rem; }
    .btn-mua:hover { background:#b56d69; border-color:#b56d69; color:#fff; }
    .btn-mua-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-header-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.6rem 1.25rem; }
    .btn-mua-header-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-danger { background:rgba(242,201,196,.3); border:1px solid rgba(201,128,124,.6); color:var(--mua-rose, #C9807C); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-danger:hover { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; }
</style>
@endpush

@section('content')
@php
    $resolveAdminPortoImg = function ($raw) {
        if (!is_string($raw) || trim($raw) === '') {
            return '';
        }
        $clean = ltrim(trim($raw), '/');
        if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://'])) {
            return $clean;
        }
        $storageRel = \Illuminate\Support\Str::startsWith($clean, 'storage/')
            ? substr($clean, strlen('storage/'))
            : $clean;

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storageRel)) {
            return asset('storage/' . $storageRel);
        }
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }
        if (file_exists(public_path('images/' . $clean))) {
            return asset('images/' . $clean);
        }
        foreach (['.jpg', '.jpeg', '.png', '.webp'] as $ext) {
            if (file_exists(public_path($clean . $ext))) {
                return asset($clean . $ext);
            }
            if (file_exists(public_path('images/' . $clean . $ext))) {
                return asset('images/' . $clean . $ext);
            }
        }
        return '';
    };

    $totalPortfolios = is_object($portfolios) && method_exists($portfolios, 'total')
        ? $portfolios->total()
        : $portfolios->count();
@endphp

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="prt-card">
    <div class="prt-head d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="prt-title fs-3 mb-0">Daftar Portofolio</h2>
            <p class="prt-muted small mb-0">{{ $totalPortfolios }} look tersedia di galeri</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (\Illuminate\Support\Facades\Route::has('admin.home.edit'))
                <a href="{{ route('admin.home.edit') }}" class="btn btn-mua-header-outline">
                    Edit Beranda
                </a>
            @endif
            <a href="{{ route('admin.portfolios.create') }}" class="btn btn-mua">
                + Tambah Look
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table prt-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Look</th>
                    <th>Kategori</th>
                    <th class="text-center">Unggulan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $portfolio)
                    @php
                        $imgUrl = $resolveAdminPortoImg($portfolio->image ?? null);
                        $focusPos = $portfolio->focus_position ?? '50% 25%';
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($imgUrl !== '')
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $portfolio->title }}"
                                         class="prt-thumb"
                                         style="object-position: {{ $focusPos }};">
                                @else
                                    <span class="prt-thumb prt-thumb-ph">
                                        {{ strtoupper(substr($portfolio->title, 0, 1)) }}
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <p class="fw-semibold mb-0">{{ $portfolio->title }}</p>
                                    <p class="prt-muted prt-desc mb-0">{{ $portfolio->description ?: 'Belum ada deskripsi' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if (!empty($portfolio->category))
                                <span class="prt-badge">{{ $portfolio->category }}</span>
                            @else
                                <span class="prt-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            @if (!empty($portfolio->is_featured))
                                <span class="prt-badge">Ya</span>
                            @else
                                <span class="prt-muted small">Tidak</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-mua-outline">Edit</a>
                            <form action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus look {{ e($portfolio->title) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-mua-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center prt-muted small py-5">
                            Belum ada data portofolio. Klik "Tambah Look" untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (is_object($portfolios) && method_exists($portfolios, 'links'))
    <div class="mt-4 d-flex justify-content-end">
        {{ $portfolios->links() }}
    </div>
@endif
@endsection