@extends('layouts.admin')

@section('title', 'Layanan Makeup')
@section('page-title', 'Layanan Makeup')
@section('page-subtitle', 'Kelola paket, harga, dan gambar layanan')

@push('styles')
<style>
    .svc-card      { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); border-radius:1.5rem; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.06); }
    .svc-head      { border-bottom:1px solid rgba(242,201,196,.7); }
    .svc-title     { font-family:'Cormorant Garamond', Georgia, serif; font-weight:700; color:var(--mua-espresso, #3B2A2A); }
    .svc-muted     { color:rgba(59,42,42,.6); }
    .svc-table thead th { background:var(--mua-cream, #FDF4F2); color:rgba(59,42,42,.7); font-size:11px; text-transform:uppercase; letter-spacing:.08em; font-weight:600; border-bottom:0; padding:.9rem 1.5rem; white-space:nowrap; }
    .svc-table tbody td { padding:1rem 1.5rem; vertical-align:middle; border-color:rgba(242,201,196,.5); color:var(--mua-espresso, #3B2A2A); }
    .svc-table tbody tr:hover > * { background-color:rgba(253,244,242,.6); }
    .svc-thumb     { width:56px; height:56px; flex-shrink:0; border-radius:.75rem; border:1px solid var(--mua-blush, #F2C9C4); object-fit:cover; }
    .svc-thumb-ph  { display:flex; align-items:center; justify-content:center; background:rgba(242,201,196,.4); color:var(--mua-rose, #C9807C); font-family:'Cormorant Garamond', Georgia, serif; font-size:1.25rem; font-weight:700; }
    .svc-desc      { max-width:20rem; font-size:.75rem; display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; overflow:hidden; }
    .svc-badge     { display:inline-block; border:1px solid rgba(184,147,90,.4); background:rgba(184,147,90,.1); color:var(--mua-gold, #B8935A); border-radius:999px; padding:.25rem .75rem; font-size:.75rem; font-weight:600; }
    .btn-mua       { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; border-radius:999px; font-weight:600; font-size:.75rem; padding:.6rem 1.25rem; }
    .btn-mua:hover { background:#b56d69; border-color:#b56d69; color:#fff; }
    .btn-mua-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-danger { background:rgba(242,201,196,.3); border:1px solid rgba(201,128,124,.6); color:var(--mua-rose, #C9807C); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-danger:hover { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; }
</style>
@endpush

@section('content')
<div class="svc-card">
    <div class="svc-head d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="svc-title fs-3 mb-0">Daftar Layanan</h2>
            <p class="svc-muted small mb-0">{{ $services->count() }} layanan tersedia di katalog</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-mua">+ Tambah Layanan</a>
    </div>

    <div class="table-responsive">
        <table class="table svc-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $s)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($s->image_url)
                                    <img src="{{ $s->image_url }}" alt="{{ $s->name }}" class="svc-thumb">
                                @else
                                    <span class="svc-thumb svc-thumb-ph">{{ strtoupper(substr($s->name, 0, 1)) }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="fw-semibold mb-0">{{ $s->name }}</p>
                                    <p class="svc-muted svc-desc mb-0">{{ $s->description ?: 'Belum ada deskripsi' }}</p>
                                </div>
                            </div>
                        </td>
                        <td><span class="svc-badge">{{ $s->category }}</span></td>
                        <td class="text-end fw-semibold text-nowrap">{{ $s->price_formatted }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-mua-outline">Edit</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $s) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus layanan {{ e($s->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-mua-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center svc-muted small py-5">Belum ada layanan. Klik "Tambah Layanan" untuk memulai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection