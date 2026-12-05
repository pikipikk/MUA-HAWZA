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

    /**
     * Ambil semua tarif transport dari database.
     * Jika tabel masih kosong, otomatis isi data bawaan sekali saja.
     */
    public static function getAllOrInit()
    {
        if (static::count() === 0) {
            foreach (static::curatedList() as $item) {
                static::create($item);
            }
        }

        return static::orderBy('fee')->get();
    }

    /**
     * Daftar data bawaan biaya transport MUA HAWZA.
     */
    public static function curatedList(): array
    {
        return [
            ['area' => 'Dalam kota (0-5 km)', 'fee' => 0,      'notes' => 'Gratis transport'],
            ['area' => '5-10 km',             'fee' => 25000,  'notes' => null],
            ['area' => '10-20 km',            'fee' => 50000,  'notes' => null],
            ['area' => '20-30 km',            'fee' => 80000,  'notes' => null],
            ['area' => 'Luar kota (> 30 km)', 'fee' => 150000, 'notes' => 'Tergantung jarak, konfirmasi via WhatsApp'],
        ];
    }
}