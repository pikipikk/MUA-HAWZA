<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\TransportFee;
use Illuminate\Database\Seeder;

// Pemilik: P1
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: users -> services -> sisanya (booking & review butuh user + service).
        // class_exists: seeder yang belum di-merge ke branch-mu dilewati, bukan error.
        if (class_exists(AdminSeeder::class)) {
            $this->call(AdminSeeder::class); // P1
        }

        Service::getAllOrInit();
        TransportFee::getAllOrInit();

        $seeders = [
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