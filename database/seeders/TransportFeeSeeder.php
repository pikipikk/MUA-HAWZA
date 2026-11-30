<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P2
// Biaya hanya data dummy, silakan sesuaikan.
class TransportFeeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $fees = [
            ['area' => 'Dalam kota (0-5 km)',  'fee' => 0,      'notes' => 'Gratis transport'],
            ['area' => '5-10 km',              'fee' => 25000,  'notes' => null],
            ['area' => '10-20 km',             'fee' => 50000,  'notes' => null],
            ['area' => '20-30 km',             'fee' => 80000,  'notes' => null],
            ['area' => 'Luar kota (> 30 km)',  'fee' => 150000, 'notes' => 'Tergantung jarak, konfirmasi via WhatsApp'],
        ];

        foreach ($fees as $fee) {
            DB::table('transport_fees')->updateOrInsert(
                ['area' => $fee['area']],
                $fee + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
