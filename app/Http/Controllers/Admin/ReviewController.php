<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReviewController extends Controller
{
    // Menampilkan semua ulasan pelanggan
    public function index(): View
    {
        $reviews = Review::with(['user', 'service'])
            ->latest()
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    // Menampilkan form edit ulasan
    public function edit(Review $review): View
    {
        return view('admin.reviews.edit', compact('review'));
    }

    // Memperbarui ulasan pelanggan
    public function update(
        Request $request,
        Review $review
    ): RedirectResponse {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $review->image;

            $data['image'] = $request->file('image')
                ->store('reviews', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            unset($data['image']);
        }

        $review->update($data);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil diperbarui.');
    }

    // Menghapus ulasan pelanggan
    public function destroy(Review $review): RedirectResponse
    {
        if ($review->image) {
            Storage::disk('public')->delete($review->image);
        }

        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}