<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'rating',
        'comment',
        'image',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public static function defaultItems(): array
    {
        return [
            [
                'email'   => 'sari@mua.test',
                'service' => 'Lamaran',
                'rating'  => 5,
                'tag'     => 'Klien Terverifikasi',
                'title'   => 'Hasil Riasan & Respons Ramah',
                'caption' => 'Klien merasa cocok dengan look riasan yang diminta serta pelayanan yang sigap.',
                'bases'   => ['images/ulasan1'],
            ],
            [
                'email'   => 'dewi@mua.test',
                'service' => 'Wisuda',
                'rating'  => 5,
                'tag'     => 'Puas & Sesuai Request',
                'title'   => 'Detail Tampilan Pas di Wajah',
                'caption' => 'Mulai dari riasan hingga penyesuaian detail terasa pas dan bikin percaya diri.',
                'bases'   => ['images/ulasan2'],
            ],
            [
                'email'   => 'rina@mua.test',
                'service' => 'Fresh Look',
                'rating'  => 5,
                'tag'     => 'Feedback Positif',
                'title'   => 'Nyaman & Direkomendasikan',
                'caption' => 'Apresiasi hangat dari klien yang merasa puas dengan hasil di hari spesialnya.',
                'bases'   => ['images/ulasan3'],
            ],
            [
                'email'   => 'sari@mua.test',
                'service' => 'Photoshoot',
                'rating'  => 5,
                'tag'     => 'Look Tahan Lama',
                'title'   => 'Riasan Tetap On Sepanjang Acara',
                'caption' => 'Makeup tetap rapi dan terlihat menawan sepanjang rangkaian kegiatan.',
                'bases'   => ['images/ulasan4'],
            ],
            [
                'email'   => 'dewi@mua.test',
                'service' => 'Unduh Mantu',
                'rating'  => 5,
                'tag'     => 'Momen Spesial',
                'title'   => 'Tampil Serasi & Berkesan',
                'caption' => 'Hasil riasan menyatu manis dengan busana dan momen kebersamaan klien.',
                'bases'   => ['images/ulasan5'],
            ],
        ];
    }

    public static function getAllOrInit(): Collection
    {
        if (static::count() === 0) {
            $fallbackUserId = User::where('role', 'user')->value('id') ?? User::value('id');
            $fallbackServiceId = Service::value('id');

            foreach (static::defaultItems() as $item) {
                $userId = User::where('email', $item['email'])->value('id') ?? $fallbackUserId;
                $serviceId = Service::where('name', $item['service'])->value('id') ?? $fallbackServiceId;

                if ($userId && $serviceId) {
                    static::create([
                        'user_id'    => $userId,
                        'service_id' => $serviceId,
                        'rating'     => $item['rating'],
                        'comment'    => $item['title'] . ' — ' . $item['caption'],
                        'image'      => static::resolveAssetPath($item['bases']),
                    ]);
                }
            }
        }

        return static::with(['user', 'service'])->get();
    }

    public function getTagLabelAttribute(): string
    {
        $tags = [
            1 => 'Klien Terverifikasi',
            2 => 'Puas & Sesuai Request',
            3 => 'Feedback Positif',
            4 => 'Look Tahan Lama',
            5 => 'Momen Spesial',
        ];

        return $tags[$this->id] ?? 'Klien Terverifikasi';
    }

    public function getTitleLabelAttribute(): string
    {
        if (!empty($this->comment) && str_contains($this->comment, ' — ')) {
            return trim(explode(' — ', $this->comment, 2)[0]);
        }

        return $this->user?->name ?? 'Klien MUA HAWZA';
    }

    public function getCaptionTextAttribute(): string
    {
        if (!empty($this->comment) && str_contains($this->comment, ' — ')) {
            return trim(explode(' — ', $this->comment, 2)[1]);
        }

        return (string) $this->comment;
    }

    public static function resolveAssetPath(array $baseNames): ?string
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

        return null;
    }
}