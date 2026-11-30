<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Pemilik: P3
class Portfolio extends Model
{
    protected $fillable = ['title', 'image', 'description'];
}
