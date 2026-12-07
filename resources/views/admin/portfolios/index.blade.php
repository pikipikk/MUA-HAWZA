@extends('layouts.admin')

@section('title', 'Kelola Portofolio')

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
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <div class="text-uppercase small fw-bold" style="color: var(--mua-gold); letter-spacing: 1.5px;">
            Admin Studio
        </div>
        <h1 class="h3 mb-1 fw-bold" style="color: var(--mua-espresso);">Daftar Portofolio</h1>
        <p class="text-muted small mb-0">
            Kelola look riasan dan dokumentasi yang tampil di halaman portofolio &amp; beranda.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if (\Illuminate\Support\Facades\Route::has('admin.home.edit'))
            <a href="{{ route('admin.home.edit') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 small fw-semibold">
                Edit Beranda
            </a>
        @endif
        <a href="{{ route('admin.portfolios.create') }}"
           class="btn rounded-pill px-4 py-2 small fw-semibold text-white"
           style="background-color: var(--mua-rose); border-color: var(--mua-rose);">
            + Tambah Look
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background-color: #fdf5f3; color: var(--mua-espresso);">
                <tr class="small text-uppercase">
                    <th class="py-3 ps-4" style="width: 90px;">Foto</th>
                    <th class="py-3">Judul</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Unggulan</th>
                    <th class="py-3 pe-4 text-end" style="width: 190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($portfolios as $portfolio)
                    @php
                        $imgUrl = $resolveAdminPortoImg($portfolio->image ?? null);
                        $focusPos = $portfolio->focus_position ?? '50% 25%';
                    @endphp
                    <tr>
                        <td class="ps-4 py-3">
                            @if ($imgUrl !== '')
                                <img src="{{ $imgUrl }}"
                                     alt="{{ $portfolio->title }}"
                                     class="rounded-3 border"
                                     style="width: 56px; height: 56px; object-fit: cover; object-position: {{ $focusPos }};">
                            @else
                                <div class="rounded-3 border d-flex align-items-center justify-content-center bg-light text-muted small"
                                     style="width: 56px; height: 56px;">
                                    No Img
                                </div>
                            @endif
                        </td>
                        <td class="py-3">
                            <div class="fw-semibold" style="color: var(--mua-espresso);">{{ $portfolio->title }}</div>
                            @if (!empty($portfolio->description))
                                <div class="small text-muted text-truncate" style="max-width: 340px;">
                                    {{ $portfolio->description }}
                                </div>
                            @endif
                        </td>
                        <td class="py-3">
                            {{ $portfolio->category ?: '-' }}
                        </td>
                        <td class="py-3">
                            @if (!empty($portfolio->is_featured))
                                <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(184, 147, 90, 0.2); color: var(--mua-espresso);">
                                    Ya
                                </span>
                            @else
                                <span class="text-muted small">Tidak</span>
                            @endif
                        </td>
                        <td class="pe-4 py-3 text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('admin.portfolios.edit', $portfolio) }}"
                                   class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                    Edit
                                </a>
                                <form action="{{ route('admin.portfolios.destroy', $portfolio) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus portofolio ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            Belum ada data portofolio. Klik <strong>+ Tambah Look</strong> untuk menambahkan look pertama.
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