
@extends('layouts.admin')

@section('title', 'Kelola Ulasan')
@section('page-title', 'Kelola Ulasan')
@section('page-subtitle', 'Lihat dan kelola ulasan pelanggan MUA HAWZA')

@push('styles')
<style>
    .rev-card {
        background: #fff;
        border: 1px solid var(--mua-blush, #F2C9C4);
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
    }

    .rev-head {
        border-bottom: 1px solid rgba(242,201,196,.7);
    }

    .rev-title {
        font-family: 'Cormorant Garamond', Georgia, serif;
        font-weight: 700;
        color: var(--mua-espresso, #3B2A2A);
    }

    .rev-muted {
        color: rgba(59,42,42,.6);
    }

    .rev-table thead th {
        background: var(--mua-cream, #FDF4F2);
        color: rgba(59,42,42,.7);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-weight: 600;
        padding: .9rem 1rem;
        white-space: nowrap;
    }

    .rev-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-color: rgba(242,201,196,.5);
        color: var(--mua-espresso, #3B2A2A);
    }

    .rev-table tbody tr:hover > * {
        background: rgba(253,244,242,.6);
    }

    .rev-photo {
        width: 58px;
        height: 58px;
        object-fit: cover;
        border-radius: .75rem;
        border: 1px solid #F2C9C4;
    }

    .rev-star {
        color: #D6A441;
        white-space: nowrap;
        font-size: 18px;
        letter-spacing: 2px;
    }

    .btn-rev-edit {
        background: #fff;
        border: 1px solid #F2C9C4;
        color: #3B2A2A;
        border-radius: 999px;
        padding: .4rem 1rem;
        font-size: .75rem;
        font-weight: 600;
    }

    .btn-rev-edit:hover {
        color: #C9807C;
        border-color: #C9807C;
    }

    .btn-rev-delete {
        background: rgba(242,201,196,.3);
        border: 1px solid rgba(201,128,124,.6);
        color: #C9807C;
        border-radius: 999px;
        padding: .4rem 1rem;
        font-size: .75rem;
        font-weight: 600;
    }

    .btn-rev-delete:hover {
        background: #C9807C;
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="rev-card">

    <div class="rev-head d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="rev-title fs-3 mb-0">Daftar Ulasan Pelanggan</h2>
            <p class="rev-muted small mb-0">
                {{ $reviews->total() }} ulasan tersimpan
            </p>
        </div>
    </div>

    <div class="p-3">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table rev-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Foto</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>
                            {{ $reviews->firstItem() + $loop->index }}
                        </td>

                        <td class="fw-semibold">
                            {{ $review->user->name ?? 'Pengguna' }}
                        </td>

                        <td>
                            {{ $review->service->name ?? 'Tidak disebutkan' }}
                        </td>

                        <td>
                            <span class="rev-star">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $review->rating)
                                        &#9733;
                                    @else
                                        &#9734;
                                    @endif
                                @endfor
                            </span>
                            <small>({{ $review->rating }}/5)</small>
                        </td>

                        <td style="min-width: 180px; max-width: 260px;">
                            {{ $review->comment }}
                        </td>

                        <td>
                            @if ($review->image)
                                <a href="{{ str_starts_with($review->image, 'images/') ? asset($review->image) : \Illuminate\Support\Facades\Storage::url($review->image) }}"
                                   target="_blank">
                                    <img
                                        src="{{ str_starts_with($review->image, 'images/') ? asset($review->image) : \Illuminate\Support\Facades\Storage::url($review->image) }}"
                                        alt="Foto ulasan"
                                        class="rev-photo">
                                </a>
                            @else
                                <span class="rev-muted small">Tidak ada foto</span>
                            @endif
                        </td>

                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.reviews.edit', $review) }}"
                               class="btn btn-rev-edit">
                                Edit
                            </a>

                            <form method="POST"
                                  action="{{ route('admin.reviews.destroy', $review) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-rev-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center rev-muted py-5">
                            Belum ada ulasan pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4">
        {{ $reviews->links() }}
    </div>

</div>
@endsection
