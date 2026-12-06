<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Brand;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Service;
use App\Models\TransportFee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::getAllOrInit();
        Service::getAllOrInit();
        TransportFee::getAllOrInit();
        Brand::getAllOrInit();
        Portfolio::getAllOrInit();
        Booking::getAllOrInit();
        Review::getAllOrInit();
    }
}