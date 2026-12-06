
<div class="card h-100 border-0 shadow-sm"
     style="border-radius: 15px;">

    <div class="card-body p-4">

        <h5 class="fw-bold" style="color: #3B2A2A;">
            {{ $review->user->name ?? 'Pelanggan' }}
        </h5>

        <div class="mb-3" style="color: #B8935A;">
            @for ($i = 1; $i <= 5; $i++)
                {{ $i <= $review->rating ? '★' : '☆' }}
            @endfor
        </div>

        <p style="color: #8A7775;">
            {{ $review->comment }}
        </p>

        @if ($review->image)
            <img
                src="{{ str_starts_with($review->image, 'images/') ? asset($review->image) : \Illuminate\Support\Facades\Storage::url($review->image) }}"
                alt="Foto ulasan"
                class="img-fluid rounded mt-2"
                style="max-height: 200px; object-fit: cover; width: 100%;"
                onerror="this.style.display='none';"
            >
        @endif

        @if (auth()->check() && auth()->id() === $review->user_id)
            <div class="d-flex gap-2 mt-3">

                <a href="{{ route('reviews.edit', $review->id) }}"
                   class="btn btn-sm btn-outline-secondary">
                    Edit
                </a>

                <form action="{{ route('reviews.destroy', $review->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-sm btn-outline-danger">
                        Hapus
                    </button>

                </form>
            </div>
        @endif

    </div>
</div>
