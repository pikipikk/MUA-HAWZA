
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
                src="{{ str_starts_with($review->image, 'images/')
                    ? asset($review->image)
                    : \Illuminate\Support\Facades\Storage::disk('public')->url($review->image) }}"
                alt="Foto ulasan"
                class="img-fluid rounded mt-2"
                style="max-height: 200px; object-fit: cover; width: 100%; cursor: pointer;"
                onclick="showReviewImage(this.src)"
                onerror="this.style.display='none';"
            >

            <small class="d-block mt-2 text-muted">
                Klik gambar untuk melihat ukuran penuh
            </small>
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

<!-- Popup gambar penuh -->
<div id="reviewImageModal"
     onclick="closeReviewImage()"
     style="display: none;
            position: fixed;
            z-index: 99999;
            inset: 0;
            background: rgba(0,0,0,0.9);
            align-items: center;
            justify-content: center;
            padding: 20px;
            cursor: zoom-out;">

    <button type="button"
            onclick="closeReviewImage()"
            style="position: absolute;
                   top: 15px;
                   right: 25px;
                   background: transparent;
                   border: none;
                   color: white;
                   font-size: 40px;
                   cursor: pointer;">
        &times;
    </button>

    <img id="reviewImageFull"
         src=""
         alt="Foto ulasan ukuran penuh"
         onclick="event.stopPropagation()"
         style="max-width: 95%;
                max-height: 90vh;
                width: auto;
                height: auto;
                object-fit: contain;
                border-radius: 10px;">
</div>

<script>
    function showReviewImage(imageSrc) {
        document.getElementById('reviewImageFull').src = imageSrc;
        document.getElementById('reviewImageModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeReviewImage() {
        document.getElementById('reviewImageModal').style.display = 'none';
        document.getElementById('reviewImageFull').src = '';
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeReviewImage();
        }
    });
</script>
