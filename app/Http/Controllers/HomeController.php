<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Portfolio;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

// Pemilik: P3
class HomeController extends Controller
{
    public function index(): View
    {
        $services = Schema::hasTable('services')
            ? DB::table('services')->orderBy('id')->limit(6)->get()
            : collect();

        $reviews = Schema::hasTable('reviews')
            ? DB::table('reviews')
                ->join('users', 'reviews.user_id', '=', 'users.id')
                ->select('reviews.rating', 'reviews.comment', 'users.name as user_name')
                ->orderByDesc('reviews.id')
                ->limit(3)
                ->get()
            : collect();

        $portfolios = Portfolio::orderByDesc('id')->limit(8)->get();

        return view('home', [
            'portfolios'         => $portfolios,
            'heroPortfolio'      => $portfolios->first(),
            'secondaryPortfolio' => $portfolios->skip(1)->first(),
            'brands'             => Brand::orderBy('name')->get(),
            'services'           => $services,
            'reviews'            => $reviews,
        ]);
    }
}