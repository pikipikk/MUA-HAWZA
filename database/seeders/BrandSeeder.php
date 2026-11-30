<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P3
// Data dummy, silakan ganti dengan brand yang benar-benar dipakai MUA.
class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $brands = [
            ['name' => 'Wardah',     'description' => 'Base makeup dan lip product',   'logo' => 'images/seed/brand-1.svg'],
            ['name' => 'Make Over',  'description' => 'Foundation dan palet eyeshadow', 'logo' => 'images/seed/brand-2.svg'],
            ['name' => 'Maybelline', 'description' => 'Mascara dan eyeliner',          'logo' => 'images/seed/brand-3.svg'],
            ['name' => 'NYX',        'description' => 'Setting spray dan primer',      'logo' => 'images/seed/brand-4.svg'],
            ['name' => 'MAC',        'description' => 'Lipstik dan concealer',         'logo' => 'images/seed/brand-5.svg'],
            ['name' => 'Focallure',  'description' => 'Blush dan highlighter',         'logo' => 'images/seed/brand-6.svg'],
        ];

        foreach ($brands as $brand) {
            DB::table('brands')->updateOrInsert(
                ['name' => $brand['name']],
                $brand + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
