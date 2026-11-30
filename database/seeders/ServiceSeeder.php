<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P2
// Harga hanya data dummy, silakan sesuaikan.
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $services = [
            ['name' => 'Makeup Wisuda', 'category' => 'Wisuda', 'price' => 250000,
             'description' => 'Makeup natural tahan lama untuk wisuda, sudah termasuk hairdo sederhana.',
             'image' => 'images/seed/service-1.svg'],
            ['name' => 'Makeup Kondangan', 'category' => 'Pesta', 'price' => 300000,
             'description' => 'Soft glam untuk undangan pernikahan dan acara keluarga.',
             'image' => 'images/seed/service-2.svg'],
            ['name' => 'Makeup Photoshoot', 'category' => 'Photoshoot', 'price' => 400000,
             'description' => 'Makeup kamera-ready untuk foto produk, keluarga, atau editorial.',
             'image' => 'images/seed/service-3.svg'],
            ['name' => 'Makeup Prewedding', 'category' => 'Pernikahan', 'price' => 500000,
             'description' => 'Makeup untuk sesi prewedding, indoor maupun outdoor.',
             'image' => 'images/seed/service-4.svg'],
            ['name' => 'Makeup Pengiring Pengantin', 'category' => 'Pernikahan', 'price' => 350000,
             'description' => 'Makeup untuk bridesmaid dan keluarga inti, harga per orang.',
             'image' => 'images/seed/service-5.svg'],
            ['name' => 'Makeup Akad Nikah', 'category' => 'Pernikahan', 'price' => 1200000,
             'description' => 'Makeup pengantin untuk akad nikah, termasuk hairdo dan touch up.',
             'image' => 'images/seed/service-6.svg'],
            ['name' => 'Makeup Resepsi', 'category' => 'Pernikahan', 'price' => 1500000,
             'description' => 'Makeup pengantin glam untuk resepsi, termasuk hairdo dan touch up.',
             'image' => 'images/seed/service-7.svg'],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['name' => $service['name']],
                $service + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
