<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::latest()->paginate(12);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        return view('admin.portfolios.create');
    }

    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['focus_position'] = $request->filled('focus_position')
            ? trim((string) $request->input('focus_position'))
            : '50% 25%';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('portfolios', 'public');
        }

        Portfolio::create($data);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->validate([
            'title'          => ['required', 'string', 'max:150'],
            'category'       => ['required', 'string', 'max:100'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'focus_position' => ['nullable', 'string', 'max:50'],
            'is_featured'    => ['nullable', 'boolean'],
            'image'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'title.required'    => 'Judul portofolio wajib diisi.',
            'category.required' => 'Kategori riasan/pelatihan wajib diisi.',
            'image.image'       => 'File harus berupa gambar.',
            'image.mimes'       => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max'         => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['focus_position'] = $request->filled('focus_position')
            ? trim((string) $request->input('focus_position'))
            : ($portfolio->focus_position ?? '50% 25%');

        if ($request->hasFile('image')) {
            if (!empty($portfolio->image) && Storage::disk('public')->exists($portfolio->image)) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $data['image'] = $request->file('image')->store('portfolios', 'public');
        }

        $portfolio->update($data);

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil diubah.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        if (!empty($portfolio->image) && Storage::disk('public')->exists($portfolio->image)) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}