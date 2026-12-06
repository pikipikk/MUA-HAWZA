<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class HomeSetting extends Model
{
    protected $fillable = [
        'hero_pill',
        'hero_headline',
        'hero_subcopy',
        'hero_main_image',
        'hero_class_image',
        'owner_image',
        'owner_bio',
        'perk_1_title',
        'perk_1_desc',
        'perk_2_title',
        'perk_2_desc',
        'perk_3_title',
        'perk_3_desc',
    ];

    public static function current(): self
    {
        $defaults = [
            'hero_pill'        => 'Makeup Artist & Beauty Studio',
            'hero_headline'    => 'Tampil Memukau di Setiap Momen Spesial',
            'hero_subcopy'     => 'Layanan riasan pengantin, wisuda, acara spesial, serta kelas makeup privat dengan hasil halus dan tahan lama.',
            'hero_main_image'  => null,
            'hero_class_image' => null,
            'owner_image'      => null,
            'owner_bio'        => 'Berpengalaman menangani berbagai look riasan dengan pendekatan personal sesuai karakter wajah dan busana.',
            'perk_1_title'     => 'Produk Terkurasi',
            'perk_1_desc'      => 'Menggunakan kosmetik original dan higienis untuk hasil riasan yang nyaman dan tahan lama.',
            'perk_2_title'     => 'Konsultasi Look',
            'perk_2_desc'      => 'Penyesuaian warna, gaya riasan, dan hijab/hairdo sesuai tema acara.',
            'perk_3_title'     => 'Tepat Waktu & Rapi',
            'perk_3_desc'      => 'Pelayanan profesional dengan persiapan matang untuk menjaga kelancaran acara.',
        ];

        try {
            if (!Schema::hasTable('home_settings')) {
                return new self($defaults);
            }

            $setting = self::query()->first();

            if (!$setting) {
                $setting = self::query()->create($defaults);
            }

            return $setting;
        } catch (\Throwable $e) {
            return new self($defaults);
        }
    }
}