<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'barber_id',
        'service_id',
        'booking_mode',
        'booking_date',
        'slot_time',
        'customer_name',
        'customer_phone',
        'customer_address',
        'address_notes',
        'latitude',
        'longitude',
        'distance_km',
        'transport_fee',
        'service_price',
        'addons',
        'addons_price',
        'total_price',
        'payment_method',
        'payment_status',
        'order_status',
        'eta_minutes',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date:Y-m-d',
            'latitude' => 'float',
            'longitude' => 'float',
            'distance_km' => 'float',
            'transport_fee' => 'integer',
            'service_price' => 'integer',
            'addons' => 'array',
            'addons_price' => 'integer',
            'total_price' => 'integer',
            'eta_minutes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BookingMessage::class);
    }
}
