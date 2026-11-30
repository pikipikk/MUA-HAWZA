<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Pemilik: P5
// Tanggal dibuat relatif dari hari ini, jadi kalender selalu punya data saat demo.
// Tidak ada cek bentrok otomatis: admin yang memutuskan saat konfirmasi lewat WhatsApp.
// Ada dua booking confirmed di tanggal yang sama (jam berbeda) untuk menunjukkan beberapa jam dalam sehari di kalender.
class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $today = Carbon::today();

        $userId = fn (string $email) => DB::table('users')->where('email', $email)->value('id');
        $serviceId = fn (string $name) => DB::table('services')->where('name', $name)->value('id');

        $sari = $userId('sari@mua.test');
        $dewi = $userId('dewi@mua.test');
        $rina = $userId('rina@mua.test');

        $bookings = [
            // confirmed -> tampil di kalender
            ['user_id' => $sari, 'name' => 'Sari Wulandari', 'days' => 3,  'time' => '08:00', 'location' => 'Gedung Serbaguna',
             'service' => 'Makeup Akad Nikah',   'notes' => 'Kebaya warna putih', 'status' => 'confirmed'],
            ['user_id' => $dewi, 'name' => 'Dewi Anggraini', 'days' => 3,  'time' => '14:00', 'location' => 'Rumah pemesan',
             'service' => 'Makeup Kondangan',    'notes' => null,                 'status' => 'confirmed'],
            ['user_id' => $rina, 'name' => 'Rina Maharani',  'days' => 7,  'time' => '06:30', 'location' => 'Kampus',
             'service' => 'Makeup Wisuda',       'notes' => 'Pakai toga',         'status' => 'confirmed'],
            ['user_id' => null,  'name' => 'Bu Lestari (booking manual)', 'days' => 12, 'time' => '09:00', 'location' => 'Hotel',
             'service' => 'Makeup Resepsi',      'notes' => 'Dipesan lewat telepon', 'status' => 'confirmed'],
            ['user_id' => $sari, 'name' => 'Sari Wulandari', 'days' => 18, 'time' => '10:00', 'location' => 'Studio foto',
             'service' => 'Makeup Prewedding',   'notes' => null,                 'status' => 'confirmed'],

            // pending -> menunggu keputusan admin
            ['user_id' => $dewi, 'name' => 'Dewi Anggraini', 'days' => 10, 'time' => '13:00', 'location' => 'Rumah pemesan',
             'service' => 'Makeup Photoshoot',   'notes' => 'Tema vintage',       'status' => 'pending'],
            ['user_id' => $rina, 'name' => 'Rina Maharani',  'days' => 21, 'time' => '07:00', 'location' => 'Masjid',
             'service' => 'Makeup Pengiring Pengantin', 'notes' => '4 orang',     'status' => 'pending'],

            // rejected -> tidak tampil di kalender
            ['user_id' => $rina, 'name' => 'Rina Maharani',  'days' => 3,  'time' => '09:00', 'location' => 'Rumah pemesan',
             'service' => 'Makeup Kondangan',    'notes' => 'Bentrok dengan booking lain', 'status' => 'rejected'],
        ];

        foreach ($bookings as $b) {
            DB::table('bookings')->insert([
                'user_id' => $b['user_id'],
                'name' => $b['name'],
                'event_date' => $today->copy()->addDays($b['days'])->toDateString(),
                'event_time' => $b['time'],
                'location' => $b['location'],
                'service_id' => $serviceId($b['service']),
                'notes' => $b['notes'],
                'status' => $b['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
