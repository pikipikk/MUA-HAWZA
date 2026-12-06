<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'event_date',
        'event_time',
        'location',
        'service_id',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public static function getAllOrInit(): Collection
    {
        if (static::count() === 0) {
            $today = Carbon::today();

            $userId = fn (string $email) => User::where('email', $email)->value('id');
            $serviceId = fn (string $name) => Service::where('name', $name)->value('id');

            $sari = $userId('sari@mua.test');
            $dewi = $userId('dewi@mua.test');
            $rina = $userId('rina@mua.test');

            $bookings = [
                // confirmed -> tampil di kalender
                ['user_id' => $sari, 'name' => 'Sari Wulandari', 'days' => 3,  'time' => '08:00', 'location' => 'Gedung Serbaguna',
                 'service' => 'Lamaran',     'notes' => 'Kebaya warna putih',         'status' => 'confirmed'],
                ['user_id' => $dewi, 'name' => 'Dewi Anggraini', 'days' => 3,  'time' => '14:00', 'location' => 'Rumah pemesan',
                 'service' => 'Fresh Look',  'notes' => null,                         'status' => 'confirmed'],
                ['user_id' => $rina, 'name' => 'Rina Maharani',  'days' => 7,  'time' => '06:30', 'location' => 'Kampus',
                 'service' => 'Wisuda',      'notes' => 'Pakai toga',                 'status' => 'confirmed'],
                ['user_id' => null,  'name' => 'Bu Lestari (booking manual)', 'days' => 12, 'time' => '09:00', 'location' => 'Hotel',
                 'service' => 'Lamaran',     'notes' => 'Dipesan lewat telepon',      'status' => 'confirmed'],
                ['user_id' => $sari, 'name' => 'Sari Wulandari', 'days' => 18, 'time' => '10:00', 'location' => 'Studio foto',
                 'service' => 'Wisuda',      'notes' => null,                         'status' => 'confirmed'],

                // pending -> menunggu keputusan admin
                ['user_id' => $dewi, 'name' => 'Dewi Anggraini', 'days' => 10, 'time' => '13:00', 'location' => 'Rumah pemesan',
                 'service' => 'Photoshoot',  'notes' => 'Tema vintage',               'status' => 'pending'],
                ['user_id' => $rina, 'name' => 'Rina Maharani',  'days' => 21, 'time' => '07:00', 'location' => 'Masjid',
                 'service' => 'Unduh Mantu', 'notes' => '4 orang',                    'status' => 'pending'],

                // rejected -> tidak tampil di kalender
                ['user_id' => $rina, 'name' => 'Rina Maharani',  'days' => 3,  'time' => '09:00', 'location' => 'Rumah pemesan',
                 'service' => 'Photoshoot',  'notes' => 'Bentrok dengan booking lain', 'status' => 'rejected'],
            ];

            foreach ($bookings as $b) {
                static::create([
                    'user_id'    => $b['user_id'],
                    'name'       => $b['name'],
                    'event_date' => $today->copy()->addDays($b['days'])->toDateString(),
                    'event_time' => $b['time'],
                    'location'   => $b['location'],
                    'service_id' => $serviceId($b['service']),
                    'notes'      => $b['notes'],
                    'status'     => $b['status'],
                ]);
            }
        }

        return static::all();
    }
}