<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P2
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $services = [
            [
                'name' => 'Fresh Look',
                'category' => 'Harian',
                'price' => 50000,
                'description' => 'Makeup natural untuk tampilan segar sehari-hari. Harga Rp50 - 70rb, sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/makeupdaily.jpeg',
                'images' => json_encode([
                    'images/makeupdaily.jpeg',
                    'images/freshlook-2.png',
                ]),
            ],
            [
                'name' => 'Yearbook',
                'category' => 'Sekolah',
                'price' => 80000,
                'description' => 'Makeup untuk foto yearbook dan acara sekolah. Harga Rp80 - 100rb, sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/yearbook.png',
                'images' => json_encode([
                    'images/yearbook.png',
                    'images/yearbook2.png',
                ]),
            ],
            [
                'name' => 'Photoshoot',
                'category' => 'Photoshoot',
                'price' => 100000,
                'description' => 'Makeup kamera-ready untuk sesi foto. Sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/halloween2.jpeg',
                'images' => json_encode([
                    'images/halloween2.jpeg',
                ]),
            ],
            [
                'name' => 'Karnaval',
                'category' => 'Event',
                'price' => 90000,
                'description' => 'Makeup untuk karnaval dan pawai. Harga Rp90 - 130rb, sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/karnaval.jpeg',
                'images' => json_encode([
                    'images/karnaval.jpeg',
                    'images/karnaval1.jpeg',
                    'images/adat.jpeg',
                ]),
            ],
            [
                'name' => 'Wisuda',
                'category' => 'Wisuda',
                'price' => 120000,
                'description' => 'Makeup natural tahan lama untuk wisuda. Sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/wisudaa.jpeg',
                'images' => json_encode([
                    'images/wisudaa.jpeg',
                    'images/wisuda2.jpeg',
                ]),
            ],
            [
                'name' => 'Lamaran',
                'category' => 'Pernikahan',
                'price' => 135000,
                'description' => 'Makeup untuk acara lamaran. Sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/lamaran.jpeg',
                'images' => json_encode([
                    'images/lamaran.jpeg',
                    'images/lamaran2.jpeg',
                ]),
            ],
            [
                'name' => 'Unduh Mantu',
                'category' => 'Pernikahan',
                'price' => 150000,
                'description' => 'Makeup untuk acara unduh mantu. Sudah termasuk bulu mata dan hijabdo.',
                'image' => 'images/unduhmantu.png',
                'images' => json_encode([
                    'images/unduhmantu.png',
                    'images/unduhmantu2.png',
                ]),
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['name' => $service['name']],
                $service + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}