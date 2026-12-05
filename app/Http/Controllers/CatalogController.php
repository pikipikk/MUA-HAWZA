<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\TransportFee;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        // Otomatis mengisi tabel services & transport_fees jika masih kosong
        Service::getAllOrInit();
        TransportFee::getAllOrInit();

        $category = $request->query('kategori');

        $services = Service::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('category')
            ->orderBy('price')
            ->get();

        return view('catalog.index', [
            'services' => $services,
            'categories' => Service::orderBy('category')->distinct()->pluck('category'),
            'activeCategory' => $category,
            'minPrice' => Service::min('price'),
            'maxPrice' => Service::max('price'),
            'transportFees' => TransportFee::orderBy('fee')->get(),
        ]);
    }

    public function show(Service $service): View
    {
        return view('catalog.show', [
            'service' => $service,
            'transportFees' => TransportFee::orderBy('fee')->get(),
            'related' => Service::where('category', $service->category)
                ->whereKeyNot($service->id)
                ->orderBy('price')
                ->limit(3)
                ->get(),
        ]);
    }
}