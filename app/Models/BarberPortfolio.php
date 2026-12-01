<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarberPortfolio extends Model
{
    protected $fillable = [
        'barber_id',
        'style_name',
        'category',
        'image_url',
        'description',
    ];

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }
}
