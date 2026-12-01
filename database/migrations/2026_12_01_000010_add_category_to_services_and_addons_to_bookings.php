<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->enum('category', ['service', 'product'])->default('service')->after('slug');
            $table->boolean('is_starting_price')->default(true)->after('price');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->json('addons')->nullable()->after('service_price');
            $table->unsignedInteger('addons_price')->default(0)->after('addons');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['category', 'is_starting_price']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['addons', 'addons_price']);
        });
    }
};
