<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P4
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $userId = fn (string $email) => DB::table('users')->where('email', $email)->value('id');
        $serviceId = fn (string $name) => DB::table('services')->where('name', $name)->value('id');

        $reviews = [
            ['email' => 'sari@mua.test', 'service' => 'Makeup Akad Nikah', 'rating' => 5,
             'comment' => 'Hasilnya natural dan tahan seharian, keluarga banyak yang memuji. Terima kasih!',
             'image' => 'images/seed/review-1.svg'],
            ['email' => 'dewi@mua.test', 'service' => 'Makeup Kondangan', 'rating' => 5,
             'comment' => 'Datang tepat waktu dan ramah. Makeup-nya awet sampai malam.',
             'image' => 'images/seed/review-2.svg'],
            ['email' => 'rina@mua.test', 'service' => 'Makeup Wisuda', 'rating' => 4,
             'comment' => 'Hasil bagus dan rapi, hanya saja saya berharap bisa lebih awal sedikit.',
             'image' => null],
            ['email' => 'sari@mua.test', 'service' => 'Makeup Prewedding', 'rating' => 5,
             'comment' => 'Cocok sekali untuk foto, hasilnya bagus di kamera.',
             'image' => 'images/seed/review-3.svg'],
            ['email' => 'dewi@mua.test', 'service' => 'Makeup Photoshoot', 'rating' => 4,
             'comment' => 'Fotografer sampai bilang makeup-nya pas. Harga sepadan.',
             'image' => null],
            ['email' => 'rina@mua.test', 'service' => null, 'rating' => 3,
             'comment' => 'Secara keseluruhan oke, proses booking lewat WhatsApp cukup cepat.',
             'image' => null],
        ];

        foreach ($reviews as $r) {
            DB::table('reviews')->insert([
                'user_id' => $userId($r['email']),
                'service_id' => $r['service'] ? $serviceId($r['service']) : null,
                'rating' => $r['rating'],
                'comment' => $r['comment'],
                'image' => $r['image'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
