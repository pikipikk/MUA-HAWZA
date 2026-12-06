<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportFee extends Model
{
    protected $fillable = ['area', 'fee', 'notes'];

    public function getFeeFormattedAttribute(): string
    {
        return $this->fee > 0 ? 'Rp '.number_format($this->fee, 0, ',', '.') : 'Gratis';
    }

    public static function getAllOrInit()
    {
        if (static::count() === 0) {
            foreach (static::curatedList() as $item) {
                static::create($item);
            }
        }

        return static::orderBy('fee')->get();
    }

    public static function curatedList(): array
    {
        return [
            ['area' => 'Studio MUA/sekitarnya (0-5 km)',    'fee' => 0,      'notes' => 'Gratis biaya transport/ datang langsung ke studio'],
            ['area' => 'Dalam kota dekat (5-10 km)',        'fee' => 15000,  'notes' => 'Area pusat kota dan sekitarnya'],
            ['area' => 'Dalam kota jauh (11-20 km)',        'fee' => 25000,  'notes' => 'Menyesuaikan titik lokasi'],
            ['area' => 'Luar kota (> 30 km)',               'fee' => 150000, 'notes' => 'Tergantung jarak, konfirmasi via WhatsApp'],
        ];
    }
}