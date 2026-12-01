<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'base_area',
        'shipping_base_fee',
        'shipping_per_km_fee',
        'free_shipping_radius_km',
        'store_latitude',
        'store_longitude',
    ];

    protected function casts(): array
    {
        return [
            'shipping_base_fee' => 'integer',
            'shipping_per_km_fee' => 'integer',
            'free_shipping_radius_km' => 'float',
            'store_latitude' => 'float',
            'store_longitude' => 'float',
        ];
    }

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'store_name' => 'Khairo Barbershop — Karang Tengah',
            'base_area' => 'Karang Tengah, Tangerang',
            'shipping_base_fee' => 10000,
            'shipping_per_km_fee' => 3000,
            'free_shipping_radius_km' => 0,
            'store_latitude' => -6.2125000,
            'store_longitude' => 106.7120000,
        ]);
    }
}
