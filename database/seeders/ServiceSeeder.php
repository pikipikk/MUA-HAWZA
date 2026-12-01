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
            ['name' => 'Fresh Look', 'category' => 'Harian', 'price' => 50000,
             'description' => 'Makeup natural untuk tampilan segar sehari-hari. Harga Rp50 - 70rb, sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-1.svg'],
            ['name' => 'Yearbook', 'category' => 'Sekolah', 'price' => 80000,
             'description' => 'Makeup untuk foto yearbook dan acara sekolah. Harga Rp80 - 100rb, sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-2.svg'],
            ['name' => 'Photoshoot', 'category' => 'Photoshoot', 'price' => 100000,
             'description' => 'Makeup kamera-ready untuk sesi foto. Sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-3.svg'],
            ['name' => 'Karnaval', 'category' => 'Event', 'price' => 90000,
             'description' => 'Makeup untuk karnaval dan pawai. Harga Rp90 - 130rb, sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-4.svg'],
            ['name' => 'Wisuda', 'category' => 'Wisuda', 'price' => 120000,
             'description' => 'Makeup natural tahan lama untuk wisuda. Sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-5.svg'],
            ['name' => 'Makeup Panggung', 'category' => 'Event', 'price' => 120000,
             'description' => 'Makeup tegas untuk tampil di panggung. Harga Rp120 - 150rb, sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-6.svg'],
            ['name' => 'Lamaran', 'category' => 'Pernikahan', 'price' => 135000,
             'description' => 'Makeup untuk acara lamaran. Sudah termasuk bulu mata dan hijabdo.',
             'image' => 'images/seed/service-7.svg'],
            ['name' => 'Unduh Mantu', 'category' => 'Pernikahan', 'price' => 150000,
             'description' => 'Makeup untuk acara unduh mantu. Sudah termasuk bulu mata dan hijabdo.',
             'image' => null],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['name' => $service['name']],
                $service + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
