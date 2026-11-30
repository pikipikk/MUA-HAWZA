<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Pemilik: P1
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: users -> services -> sisanya (booking & review butuh user + service).
        // class_exists: seeder yang belum di-merge ke branch-mu dilewati, bukan error.
        $seeders = [
            AdminSeeder::class,         // P1
            ServiceSeeder::class,       // P2
            TransportFeeSeeder::class,  // P2
            BrandSeeder::class,         // P3
            PortfolioSeeder::class,     // P3
            BookingSeeder::class,       // P5
            ReviewSeeder::class,        // P4
        ];

        foreach ($seeders as $seeder) {
            if (class_exists($seeder)) {
                $this->call($seeder);
            }
        }
    }
}
