<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('initials', 4);
            $table->string('role_title')->default('Master Barber');
            $table->unsignedTinyInteger('experience_years')->default(1);
            $table->string('specialty')->nullable();
            $table->text('bio')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_plate', 20)->nullable();
            $table->enum('status', ['ready', 'on_trip', 'busy', 'off'])->default('ready');
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->unsignedInteger('total_reviews')->default(0);
            $table->unsignedInteger('total_cuts')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barbers');
    }
};
