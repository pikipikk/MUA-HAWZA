@extends('layouts.admin')

@section('title', 'Brand')
@section('page-title', 'Brand Makeup')
@section('page-subtitle', 'Kelola brand yang dipakai dan tampil di halaman beranda')

@section('content')
<div class="card border rounded-4 bg-white shadow-sm overflow-hidden" style="border-color: var(--mua-blush) !important;">
    <div class="card-header bg-white d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-4"
         style="border-bottom-color: rgba(242, 201, 196, 0.7) !important;">
        <h3 class="font-display fs-3 fw-bold mb-0" style="color: var(--mua-espresso);">Daftar Brand</h3>
        <a href="{{ route('admin.brands.create') }}"
           class="btn btn-sm rounded-pill px-4 py-2 fw-semibold text-white"
           style="background-color: var(--mua-rose); border-color: var(--mua-rose);">
            + Tambah Brand
        </a>
    </div>

    @if ($brands->isEmpty())
        <div class="card-body p-5 text-center small" style="color: rgba(59, 42, 42, 0.6);">
            Belum ada brand. Klik “Tambah Brand” untuk menambahkan.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="text-uppercase" style="background-color: var(--mua-cream); color: rgba(59, 42, 42, 0.65); font-size: 0.75rem; letter-spacing: 0.05em;">
                    <tr>
                        <th class="px-4 py-3">Logo</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="border-color: rgba(242, 201, 196, 0.5) !important;">
                    @foreach ($brands as $brand)
                        <tr>
                            <td class="px-4 py-3">
                                @if ($brand->logo)
                                    <img src="{{ asset($brand->logo) }}"
                                         alt="{{ $brand->name }}"
                                         class="rounded-3 border bg-white object-fit-contain p-1"
                                         style="width: 48px; height: 48px; border-color: var(--mua-blush) !important;">
                                @else
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 small"
                                          style="width: 48px; height: 48px; background-color: rgba(242, 201, 196, 0.5); color: rgba(59, 42, 42, 0.5);">
                                        -
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 fw-semibold" style="color: var(--mua-espresso);">{{ $brand->name }}</td>
                            <td class="px-4 py-3" style="color: rgba(59, 42, 42, 0.7);">{{ \Illuminate\Support\Str::limit($brand->description, 60) }}</td>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('admin.brands.edit', $brand) }}"
                                       class="btn btn-sm rounded-pill px-3 py-1 fw-semibold"
                                       style="border-color: rgba(184, 147, 90, 0.5); color: var(--mua-gold);">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.brands.destroy', $brand) }}"
                                          class="m-0"
                                          onsubmit="return confirm('Hapus brand {{ addslashes($brand->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm rounded-pill px-3 py-1 fw-semibold"
                                                style="border-color: rgba(201, 128, 124, 0.6); color: var(--mua-rose);">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($brands->hasPages())
            <div class="px-4 py-3">
                {{ $brands->links() }}
            </div>
        @endif
    @endif
</div>
@endsection