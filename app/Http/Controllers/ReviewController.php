<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReviewController extends Controller
{
    // Menampilkan semua ulasan
    public function index(): View
    {
        $reviews = Review::with(['user', 'service'])
            ->latest()
            ->paginate(10);

        return view('reviews.index', compact('reviews'));
    }

    // Menyimpan ulasan baru
    public function store(StoreReviewRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('reviews', 'public');
        }

        $data['user_id'] = Auth::id();

        Review::create($data);

        return back()->with('success', 'Ulasan berhasil ditambahkan.');
    }

    // Menghapus ulasan
    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);

        if ($review->image) {
            Storage::disk('public')->delete($review->image);
        }

        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
