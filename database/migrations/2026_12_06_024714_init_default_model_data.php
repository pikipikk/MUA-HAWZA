<?php

use App\Models\Booking;
use App\Models\Brand;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Service;
use App\Models\TransportFee;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Urutan wajib: data master dulu, baru data yang punya relasi
        User::getAllOrInit();
        Service::getAllOrInit();
        TransportFee::getAllOrInit();
        Brand::getAllOrInit();
        Portfolio::getAllOrInit();
        Booking::getAllOrInit();
        Review::getAllOrInit();
    }

    public function down(): void
    {
        // Dikosongkan karena data otomatis terhapus saat migrate:fresh
    }
};