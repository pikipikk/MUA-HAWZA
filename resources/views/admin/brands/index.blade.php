@extends('layouts.admin')

@section('title', 'Brand Kosmetik')
@section('page-title', 'Brand Kosmetik')
@section('page-subtitle', 'Kelola brand kosmetik yang dipakai dan tampil di halaman beranda')

@push('styles')
<style>
    .brd-card      { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); border-radius:1.5rem; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.06); }
    .brd-head      { border-bottom:1px solid rgba(242,201,196,.7); }
    .brd-title     { font-family:'Cormorant Garamond', Georgia, serif; font-weight:700; color:var(--mua-espresso, #3B2A2A); }
    .brd-muted     { color:rgba(59,42,42,.6); }
    .brd-table thead th { background:var(--mua-cream, #FDF4F2); color:rgba(59,42,42,.7); font-size:11px; text-transform:uppercase; letter-spacing:.08em; font-weight:600; border-bottom:0; padding:.9rem 1.5rem; white-space:nowrap; }
    .brd-table tbody td { padding:1rem 1.5rem; vertical-align:middle; border-color:rgba(242,201,196,.5); color:var(--mua-espresso, #3B2A2A); }
    .brd-table tbody tr:hover > * { background-color:rgba(253,244,242,.6); }
    .brd-thumb     { width:56px; height:56px; flex-shrink:0; border-radius:.75rem; border:1px solid var(--mua-blush, #F2C9C4); object-fit:contain; background:#fff; padding:4px; }
    .brd-thumb-ph  { display:flex; align-items:center; justify-content:center; background:rgba(242,201,196,.4); color:var(--mua-rose, #C9807C); font-family:'Cormorant Garamond', Georgia, serif; font-size:1.25rem; font-weight:700; padding:0; }
    .brd-desc      { max-width:26rem; font-size:.82rem; line-height:1.45; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; color:rgba(59,42,42,.75); }
    .btn-mua       { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; border-radius:999px; font-weight:600; font-size:.75rem; padding:.6rem 1.25rem; }
    .btn-mua:hover { background:#b56d69; border-color:#b56d69; color:#fff; }
    .btn-mua-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-danger { background:rgba(242,201,196,.3); border:1px solid rgba(201,128,124,.6); color:var(--mua-rose, #C9807C); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-danger:hover { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; }
</style>
@endpush

@section('content')
@php
    $totalBrands = method_exists($brands, 'total') ? $brands->total() : $brands->count();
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

<div class="brd-card">
    <div class="brd-head d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="brd-title fs-3 mb-0">Daftar Brand</h2>
            <p class="brd-muted small mb-0">{{ $totalBrands }} brand kosmetik terdaftar</p>
        </div>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-mua">+ Tambah Brand</a>
    </div>

    <div class="table-responsive">
        <table class="table brd-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Brand</th>
                    <th>Deskripsi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($brands as $brand)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($brand->logo)
                                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" class="brd-thumb">
                                @else
                                    <span class="brd-thumb brd-thumb-ph">{{ strtoupper(substr($brand->name, 0, 1)) }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="fw-semibold mb-0">{{ $brand->name }}</p>
                                    <p class="brd-muted small mb-0">
                                        {{ $brand->logo ? 'Logo tersedia' : 'Tanpa logo' }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="brd-desc mb-0">{{ $brand->description ?: 'Belum ada deskripsi' }}</p>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-mua-outline">Edit</a>
                            <form method="POST"
                                  action="{{ route('admin.brands.destroy', $brand) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus brand {{ e($brand->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-mua-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center brd-muted small py-5">
                            Belum ada brand. Klik "Tambah Brand" untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (method_exists($brands, 'hasPages') && $brands->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $brands->links() }}
    </div>
@endif
@endsection