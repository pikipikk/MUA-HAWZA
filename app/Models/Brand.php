<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Pemilik: P3
class Brand extends Model
{
    protected $fillable = ['name', 'logo', 'description'];
}
