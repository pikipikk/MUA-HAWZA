<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

// Pemilik: P3
class Portfolio extends Model
{
    protected $fillable = ['title', 'image', 'description'];

    public static function defaultItems(): array
    {
        return [
            [
                'title'       => 'Makeup Lamaran',
                'bases'       => ['images/lamaran'],
                'description' => 'Lamaran - Riasan lembut dan elegan untuk momen lamaran.',
            ],
            [
                'title'       => 'Wisuda Soft Glam',
                'bases'       => ['images/wisuda'],
                'description' => 'Wisuda - Tampilan soft glam natural bercahaya untuk hari kelulusan.',
            ],
            [
                'title'       => 'Rias Adat Tradisional',
                'bases'       => ['images/adat'],
                'description' => 'Adat / Akad - Riasan busana adat dan akad yang anggun serta tahan lama.',
            ],
            [
                'title'       => 'Karnaval & Kreasi',
                'bases'       => ['images/karnaval'],
                'description' => 'Karnaval - Riasan panggung dan parade dengan detail artistik.',
            ],
            [
                'title'       => 'Wisuda Anggun',
                'bases'       => ['images/wisuda2'],
                'description' => 'Wisuda - Riasan wisuda klasik yang rapi sepanjang acara.',
            ],
            [
                'title'       => 'Rias Tari Pertunjukan',
                'bases'       => ['images/nari'],
                'description' => 'Tari / Stage - Rias pertunjukan tari dengan karakter tegas dan awet.',
            ],
            [
                'title'       => 'Makeup Karakter & Event',
                'bases'       => ['images/halloween1'],
                'description' => 'Event / Party - Kreasi riasan tematik untuk acara spesial dan pesta.',
            ],
            [
                'title'       => 'Perpisahan & Acara',
                'bases'       => ['images/perpisahanSD'],
                'description' => 'Acara Spesial - Riasan segar dan manis untuk acara perpisahan.',
            ],
        ];
    }

    public static function getAllOrInit(): Collection
    {
        if (static::count() === 0) {
            foreach (static::defaultItems() as $item) {
                static::create([
                    'title'       => $item['title'],
                    'image'       => static::resolveAssetPath($item['bases'], 'images/seed/portfolio-1.svg'),
                    'description' => $item['description'],
                ]);
            }
        }

        return static::all();
    }

    public function getCategoryLabelAttribute(): string
    {
        if (!empty($this->description) && str_contains($this->description, ' - ')) {
            return trim(explode(' - ', $this->description, 2)[0]);
        }

        return match ($this->filter_key) {
            'wedding' => 'Adat / Akad',
            'wisuda'  => 'Wisuda / Lamaran',
            default   => 'Event / Party',
        };
    }

    public function getFilterKeyAttribute(): string
    {
        $haystack = strtolower(($this->title ?? '') . ' ' . ($this->description ?? ''));

        if (str_contains($haystack, 'wedding') || str_contains($haystack, 'akad') || str_contains($haystack, 'adat') || str_contains($haystack, 'bridal')) {
            return 'wedding';
        }

        if (str_contains($haystack, 'wisuda') || str_contains($haystack, 'graduation') || str_contains($haystack, 'lamaran') || str_contains($haystack, 'perpisahan')) {
            return 'wisuda';
        }

        return 'party';
    }

    public function getFocusPositionAttribute(): string
    {
        $title = strtolower($this->title ?? '');

        if (str_contains($title, 'tari')) {
            return '50% 18%';
        }

        if (str_contains($title, 'adat') || str_contains($title, 'karnaval')) {
            return '50% 20%';
        }

        return '50% 25%';
    }

    public static function resolveAssetPath(array $baseNames, string $fallback): string
    {
        $extensions = ['', '.jpg', '.jpeg', '.png', '.webp'];

        foreach ($baseNames as $name) {
            $clean = ltrim(trim($name), '/');
            foreach ($extensions as $ext) {
                $candidate = $clean . $ext;
                if (file_exists(public_path($candidate))) {
                    return $candidate;
                }
            }
        }

        return $fallback;
    }
}