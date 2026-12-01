<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name')->default('Khairo Barbershop — Karang Tengah');
            $table->string('base_area')->default('Karang Tengah, Tangerang');
            $table->unsignedInteger('shipping_base_fee')->default(10000);
            $table->unsignedInteger('shipping_per_km_fee')->default(3000);
            $table->decimal('free_shipping_radius_km', 4, 2)->default(0.00);
            $table->decimal('store_latitude', 10, 7)->default(-6.2125000);
            $table->decimal('store_longitude', 10, 7)->default(106.7120000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
