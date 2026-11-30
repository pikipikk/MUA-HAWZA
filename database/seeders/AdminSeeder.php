<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Pemilik: P1
// Login dummy (password semuanya: password)
//   admin : admin@mua.test
//   user  : sari@mua.test, dewi@mua.test, rina@mua.test
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $password = Hash::make('password');

        $users = [
            ['name' => 'Admin MUA',  'email' => 'admin@mua.test', 'phone' => '081234567890', 'role' => 'admin'],
            ['name' => 'Sari Wulandari', 'email' => 'sari@mua.test', 'phone' => '081111111111', 'role' => 'user'],
            ['name' => 'Dewi Anggraini', 'email' => 'dewi@mua.test', 'phone' => '082222222222', 'role' => 'user'],
            ['name' => 'Rina Maharani',  'email' => 'rina@mua.test', 'phone' => '083333333333', 'role' => 'user'],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                $user + [
                    'email_verified_at' => $now,
                    'password' => $password,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
