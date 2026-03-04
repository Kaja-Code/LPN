<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rental_properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location_manual')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('description')->nullable();
            $table->integer('beds')->nullable();
            $table->integer('baths')->nullable();
            $table->integer('sqft')->nullable();
            $table->json('images')->nullable(); // Store up to 10 image paths
            $table->string('type');
            $table->decimal('rent_price', 15, 2);         // Monthly rent in LKR
            $table->boolean('negotiable')->default(false);
            $table->decimal('advance_amount', 15, 2)->nullable(); // Advance payment
            $table->integer('rent_years')->nullable();    // Lease duration in years
            $table->enum('status', ['available', 'rented'])->default('available');
            $table->boolean('display')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_properties');
    }
};
