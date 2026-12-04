<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Review;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReviewController extends Controller
{
    use AuthorizesRequests;

    // Menampilkan semua ulasan
    public function index(): View
    {
        $reviews = Review::with(['user', 'service'])
            ->latest()
            ->paginate(10);

        return view('reviews.index', compact('reviews'));
    }

    // Menampilkan form tambah ulasan
    public function create(): View
    {
        return view('reviews.create');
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

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Ulasan berhasil ditambahkan.');
    }

    // Menampilkan form edit ulasan
    public function edit(Review $review): View
    {
        $this->authorize('update', $review);

        return view('reviews.edit', compact('review'));
    }

    // Memperbarui ulasan
    public function update(
        StoreReviewRequest $request,
        Review $review
    ): RedirectResponse {

        $this->authorize('update', $review);

        $data = $request->validated();

        if ($request->hasFile('image')) {

            // Menghapus foto lama
            if ($review->image) {
                Storage::disk('public')->delete($review->image);
            }

            // Menyimpan foto baru
            $data['image'] = $request->file('image')
                ->store('reviews', 'public');

        } else {
            // Mempertahankan foto lama
            unset($data['image']);
        }

        $review->update($data);

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Ulasan berhasil diperbarui.');
    }

    // Menghapus ulasan
    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);

        // Menghapus foto ulasan
        if ($review->image) {
            Storage::disk('public')->delete($review->image);
        }

        $review->delete();

        return redirect()
            ->route('reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
