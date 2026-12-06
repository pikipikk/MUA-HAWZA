<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Determine whether the user has the admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function getAllOrInit(): Collection
    {
        $now = now();

        $users = [
            ['name' => 'Admin MUA',      'email' => 'admin@mua.test', 'phone' => '081234567890', 'role' => 'admin'],
            ['name' => 'Sari Wulandari', 'email' => 'sari@mua.test',  'phone' => '081111111111', 'role' => 'user'],
            ['name' => 'Dewi Anggraini', 'email' => 'dewi@mua.test',  'phone' => '082222222222', 'role' => 'user'],
            ['name' => 'Rina Maharani',  'email' => 'rina@mua.test',  'phone' => '083333333333', 'role' => 'user'],
        ];

        foreach ($users as $user) {
            static::updateOrCreate(
                ['email' => $user['email']],
                $user + [
                    'email_verified_at' => $now,
                    'password' => 'password',
                ]
            );
        }

        return static::all();
    }
}