<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

// Pemilik: P3
class Brand extends Model
{
    protected $fillable = ['name', 'logo', 'description'];

    public static function defaultItems(): array
    {
        return [
            [
                'name'        => 'Inez',
                'bases'       => ['images/inez'],
                'description' => 'Produk riasan lokal dengan pigmentasi tinggi dan tahan lama.',
            ],
            [
                'name'        => 'Wardah',
                'bases'       => ['images/wardah'],
                'description' => 'Kosmetik halal dengan formula ringan dan ramah di kulit.',
            ],
            [
                'name'        => 'Skintific',
                'bases'       => ['images/skintific'],
                'description' => 'Skin prep dan base makeup untuk hasil halus serta menjaga skin barrier.',
            ],
            [
                'name'        => 'LT Pro',
                'bases'       => ['images/LTpro', 'images/ltpro'],
                'description' => 'Rangkaian makeup profesional untuk ketahanan riasan acara spesial.',
            ],
            [
                'name'        => 'La Tulipe',
                'bases'       => ['images/latulipe'],
                'description' => 'Kosmetik klasik terpercaya untuk hasil riasan rapi dan natural.',
            ],
        ];
    }

    public static function getAllOrInit(): Collection
    {
        if (static::count() === 0) {
            foreach (static::defaultItems() as $item) {
                static::create([
                    'name'        => $item['name'],
                    'logo'        => static::resolveAssetPath($item['bases']),
                    'description' => $item['description'],
                ]);
            }
        }

        return static::all();
    }

    public static function resolveAssetPath(array $baseNames): ?string
    {
        $extensions = ['', '.jpg', '.jpeg', '.png', '.webp'];

        foreach ($baseNames as$name) {
            $clean = ltrim(trim($name), '/');
            foreach ($extensions as $ext) {$candidate = $clean .$ext;
                if (file_exists(public_path($candidate))) {
                    return $candidate;
                }
            }
        }

        return null;
    }
}