<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Pemilik: P3
class PortfolioController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        return view('admin.portfolios.index', [
            'portfolios' => Portfolio::orderByDesc('id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolios.create');
    }

    public function store(StorePortfolioRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image'] = $this->storeImage($request->file('image'), 'portfolios');

        Portfolio::create($data);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.edit', ['portfolio' => $portfolio]);
    }

    public function update(StorePortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $this->deleteImage($portfolio->image);
            $data['image'] = $this->storeImage($request->file('image'), 'portfolios');
        }

        $portfolio->update($data);

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->deleteImage($portfolio->image);
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}
