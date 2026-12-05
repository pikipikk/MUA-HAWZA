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

    /**
     * Ambil semua layanan dari database.
     * Jika tabel masih kosong, otomatis isi data bawaan sekali saja.
     */
    public static function getAllOrInit()
    {
        if (static::count() === 0) {
            foreach (static::curatedList() as $item) {
                static::create([
                    'name'        => $item['name'],
                    'category'    => $item['category'],
                    'price'       => $item['price'],
                    'description' => $item['description'],
                    'image'       => $item['photos'][0] ?? null,
                    'images'      => $item['photos'],
                ]);
            }
        }

        return static::orderBy('id')->get();
    }

    /**
     * Daftar data bawaan layanan MUA HAWZA.
     */
    public static function curatedList(): array
    {
        return [
            [
                'name'        => 'Fresh Look',
                'category'    => 'Harian',
                'price'       => 50000,
                'description' => 'Riasan lembut dengan hasil complexion ringan dan menyatu alami di kulit. Menonjolkan rona pipi yang segar, alis natural, bulu mata lentik tipis, serta sentuhan bibir glossy sehat untuk tampilan manis sehari-hari maupun acara santai. Kisaran harga Rp50.000 – Rp70.000.',
                'photos'      => ['images/makeupdaily.jpeg', 'images/freshlook-2.png', 'images/freshlook3.png'],
            ],
            [
                'name'        => 'Yearbook',
                'category'    => 'Sekolah',
                'price'       => 80000,
                'description' => 'Riasan yang manis, playful, dan fotogenik untuk mengabadikan momen buku tahunan sekolah. Fokus pada perona pipi yang segar, riasan mata ekspresif, serta base makeup yang menyatu halus di kulit remaja agar tetap glowing di bawah pencahayaan luar ruangan maupun studio. Kisaran harga Rp80.000 – Rp100.000.',
                'photos'      => ['images/yearbook.png', 'images/yearbook2.png'],
            ],
            [
                'name'        => 'Photoshoot',
                'category'    => 'Photoshoot',
                'price'       => 100000,
                'description' => 'Riasan berpresisi tinggi dengan teknik sculpting, highlight, dan kontur tegas yang diformulasikan khusus agar wajah tidak terlihat pucat atau datar di depan lensa kamera maupun lampu flash studio. Warna dan dimensi riasan disesuaikan dengan konsep pemotretan (editorial, katalog, maupun potret personal).',
                'photos'      => ['images/halloween2.jpeg'],
            ],
            [
                'name'        => 'Karnaval',
                'category'    => 'Event',
                'price'       => 90000,
                'description' => 'Riasan panggung dan pawai yang tebal, artistik, dan kaya warna agar tetap mencuri perhatian dari jarak pandang jauh maupun di bawah terik matahari. Menggunakan teknik penguncian makeup berlapis sehingga tahan keringat selama arak-arakan atau pertunjukan berlangsung. Kisaran harga Rp90.000 – Rp130.000 (menyesuaikan tingkat kerumitan karakter/tema).',
                'photos'      => ['images/karnaval.jpeg', 'images/karnaval1.jpeg', 'images/adat.jpeg'],
            ],
            [
                'name'        => 'Wisuda',
                'category'    => 'Wisuda',
                'price'       => 120000,
                'description' => 'Riasan yang elegan dengan ketahanan ekstra (long-wear) agar wajah tetap flawless dan tidak mudah luntur sepanjang acara. Perpaduan complexion mulus dengan riasan mata lembut yang bikin wajah tampak cerah berkelas di balik toga.',
                'photos'      => ['images/wisudaa.jpeg', 'images/wisuda2.jpeg'],
            ],
            [
                'name'        => 'Lamaran',
                'category'    => 'Pernikahan',
                'price'       => 135000,
                'description' => 'Riasan romantis bernuansa manis dan anggun untuk momen spesial pertunangan. Menekankan tampilan kulit sehat bercahaya dengan gradasi eyeshadow hangat dan riasan bibir memikat yang selaras dengan kebaya maupun busana lamaranmu, sehingga tampak memukau saat sesi tukar cincin.',
                'photos'      => ['images/lamaran.jpeg', 'images/lamaran2.jpeg'],
            ],
            [
                'name'        => 'Unduh Mantu',
                'category'    => 'Pernikahan',
                'price'       => 150000,
                'description' => 'Riasan spesial bernuansa mewah dan berwibawa untuk acara resepsi keluarga maupun prosesi unduh mantu. Menggunakan teknik complexion berdaya tutup optimal yang halus namun tetap nyaman dipakai berjam-jam menyapa tamu, dipadukan dengan riasan mata tegas dan elegan agar aura pengantin atau tuan rumah tampil maksimal.',
                'photos'      => ['images/unduhmantu.png', 'images/unduhmantu2.png'],
            ],
        ];
    }
}