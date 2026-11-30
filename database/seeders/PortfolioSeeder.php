<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P3
// Gambar masih placeholder. Ganti file di public/images/seed/ dengan foto asli kalau ada.
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $portfolios = [
            ['title' => 'Akad Nikah Natural',  'description' => 'Makeup pengantin natural untuk akad.'],
            ['title' => 'Resepsi Glam',        'description' => 'Makeup glam untuk resepsi pernikahan.'],
            ['title' => 'Wisuda Fresh Look',   'description' => 'Makeup segar tahan lama untuk wisuda.'],
            ['title' => 'Prewedding Outdoor',  'description' => 'Makeup untuk sesi foto prewedding outdoor.'],
            ['title' => 'Photoshoot Editorial', 'description' => 'Makeup bold untuk keperluan editorial.'],
            ['title' => 'Kondangan Soft Glam', 'description' => 'Soft glam untuk tamu undangan.'],
            ['title' => 'Pengiring Pengantin', 'description' => 'Makeup seragam untuk bridesmaid.'],
            ['title' => 'Dewy Flawless',       'description' => 'Base dewy dengan finishing halus.'],
        ];

        foreach ($portfolios as $i => $portfolio) {
            DB::table('portfolios')->updateOrInsert(
                ['title' => $portfolio['title']],
                $portfolio + [
                    'image' => 'images/seed/portfolio-' . ($i + 1) . '.svg',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
