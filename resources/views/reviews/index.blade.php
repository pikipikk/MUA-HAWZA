
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <p class="text-uppercase mb-2" style="color: #B8935A; letter-spacing: 3px;">
            Testimoni Pelanggan
        </p>

        <h1 class="fw-bold" style="color: #3B2A2A;">
            Ulasan & Pengalaman
        </h1>

        <p style="color: #8A7775;">
            Cerita dan pengalaman pelanggan bersama MUA HAWZA.
        </p>

        @auth
            <a href="{{ route('reviews.create') }}"
               class="btn mt-3 px-4 py-2"
               style="background-color: #C9807C; color: white; border-radius: 25px;">
                ✍ Tulis Ulasan
            </a>
        @endauth
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        @forelse ($reviews as $review)
            <div class="col-md-6 col-lg-4">
                @include('partials.review-card', ['review' => $review])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5 style="color: #3B2A2A;">
                    Belum ada ulasan
                </h5>
                <p style="color: #8A7775;">
                    Jadilah pelanggan pertama yang memberikan ulasan!
                </p>
            </div>
        @endforelse
    </div>

    @if (method_exists($reviews, 'links'))
        <div class="mt-4">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
