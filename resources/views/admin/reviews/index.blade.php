@extends('layouts.admin')

@section('title', 'Kelola Ulasan')
@section('page-title', 'Ulasan Pelanggan')
@section('page-subtitle', 'Lihat dan kelola ulasan pelanggan MUA HAWZA')

@push('styles')
<style>
    .rev-card      { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); border-radius:1.5rem; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,.06); }
    .rev-head      { border-bottom:1px solid rgba(242,201,196,.7); }
    .rev-title     { font-family:'Cormorant Garamond', Georgia, serif; font-weight:700; color:var(--mua-espresso, #3B2A2A); }
    .rev-muted     { color:rgba(59,42,42,.6); }
    .rev-table thead th { background:var(--mua-cream, #FDF4F2); color:rgba(59,42,42,.7); font-size:11px; text-transform:uppercase; letter-spacing:.08em; font-weight:600; border-bottom:0; padding:.9rem 1.5rem; white-space:nowrap; }
    .rev-table tbody td { padding:1rem 1.5rem; vertical-align:middle; border-color:rgba(242,201,196,.5); color:var(--mua-espresso, #3B2A2A); }
    .rev-table tbody tr:hover > * { background-color:rgba(253,244,242,.6); }
    .rev-thumb     { width:56px; height:56px; flex-shrink:0; border-radius:.75rem; border:1px solid var(--mua-blush, #F2C9C4); object-fit:cover; display:block; }
    .rev-thumb-ph  { display:flex; align-items:center; justify-content:center; background:rgba(242,201,196,.4); color:var(--mua-rose, #C9807C); font-family:'Cormorant Garamond', Georgia, serif; font-size:1.25rem; font-weight:700; }
    .rev-badge     { display:inline-block; border:1px solid rgba(184,147,90,.4); background:rgba(184,147,90,.1); color:var(--mua-gold, #B8935A); border-radius:999px; padding:.25rem .75rem; font-size:.75rem; font-weight:600; }
    .rev-star      { color:#D6A441; white-space:nowrap; font-size:15px; letter-spacing:1.5px; }
    .rev-comment   { max-width:22rem; font-size:.82rem; line-height:1.45; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; color:rgba(59,42,42,.82); }
    .btn-mua-outline { background:#fff; border:1px solid var(--mua-blush, #F2C9C4); color:var(--mua-espresso, #3B2A2A); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-outline:hover { border-color:var(--mua-rose, #C9807C); color:var(--mua-rose, #C9807C); background:#fff; }
    .btn-mua-danger { background:rgba(242,201,196,.3); border:1px solid rgba(201,128,124,.6); color:var(--mua-rose, #C9807C); border-radius:999px; font-weight:600; font-size:.75rem; padding:.4rem 1rem; }
    .btn-mua-danger:hover { background:var(--mua-rose, #C9807C); border-color:var(--mua-rose, #C9807C); color:#fff; }
</style>
@endpush

@section('content')
@php
    $resolveReviewImg = function ($raw) {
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
        return '';
    };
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

<div class="rev-card">
    <div class="rev-head d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="rev-title fs-3 mb-0">Daftar Ulasan Pelanggan</h2>
            <p class="rev-muted small mb-0">{{ $reviews->total() }} ulasan tersimpan</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table rev-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    @php
                        $customerName = $review->user->name ?? 'Pengguna';
                        $serviceName  = $review->service->name ?? null;
                        $imgUrl       = $resolveReviewImg($review->image ?? null);
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($imgUrl !== '')
                                    <a href="{{ $imgUrl }}" target="_blank" title="Lihat foto ulasan">
                                        <img src="{{ $imgUrl }}" alt="Foto ulasan {{ $customerName }}" class="rev-thumb">
                                    </a>
                                @else
                                    <span class="rev-thumb rev-thumb-ph">{{ strtoupper(substr($customerName, 0, 1)) }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="fw-semibold mb-0">{{ $customerName }}</p>
                                    <p class="rev-muted small mb-0">
                                        {{ $imgUrl !== '' ? 'Dengan foto hasil' : 'Tanpa foto' }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            @if ($serviceName)
                                <span class="rev-badge">{{ $serviceName }}</span>
                            @else
                                <span class="rev-muted small">Tidak disebutkan</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <span class="rev-star">
                                @for ($i = 1; $i <= 5; $i++)
                                    {!! $i <= $review->rating ? '&#9733;' : '&#9734;' !!}
                                @endfor
                            </span>
                            <span class="rev-muted small ms-1">({{ $review->rating }}/5)</span>
                        </td>
                        <td>
                            <p class="rev-comment mb-0" title="{{ $review->comment }}">
                                {{ $review->comment }}
                            </p>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.reviews.edit', $review) }}" class="btn btn-mua-outline">Edit</a>
                            <form method="POST"
                                  action="{{ route('admin.reviews.destroy', $review) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus ulasan dari {{ e($customerName) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-mua-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center rev-muted small py-5">Belum ada ulasan pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (method_exists($reviews, 'hasPages') && $reviews->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $reviews->links() }}
    </div>
@endif
@endsection