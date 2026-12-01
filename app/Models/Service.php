<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = ['name', 'category', 'price', 'description', 'image', 'images'];

    protected $casts = [
        'images' => 'array',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Rp 250.000
    public function getPriceFormattedAttribute(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    // null kalau belum ada gambar, view menampilkan placeholder sendiri
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }

    // Gabungan foto utama + kumpulan foto tambahan untuk galeri geser di katalog
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];

        if ($this->image_url) {
            $urls[] = $this->image_url;
        }

        foreach ($this->images ?? [] as $path) {
            $url = str_starts_with($path, 'http') ? $path : asset($path);
            if (! in_array($url, $urls)) {
                $urls[] = $url;
            }
        }

        return $urls;
    }

    // Tombol "Tanya via WhatsApp" di katalog (nomor dari config/booking.php)
    public function getWhatsappUrlAttribute(): string
    {
        $message = "Halo kak, saya ingin bertanya tentang layanan {$this->name}. Apakah masih tersedia?";

        return 'https://wa.me/'.config('booking.wa_number').'?text='.rawurlencode($message);
    }
}