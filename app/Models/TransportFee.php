<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportFee extends Model
{
    protected $fillable = ['area', 'fee', 'notes'];

    public function getFeeFormattedAttribute(): string
    {
        return $this->fee > 0 ? 'Rp '.number_format($this->fee, 0, ',', '.') : 'Gratis';
    }
}
