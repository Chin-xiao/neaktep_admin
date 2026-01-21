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
    Schema::create('hotels', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('location');
        $table->decimal('price', 10, 2);

        // FIX: Use decimal instead of double or unsignedDecimal
        $table->decimal('rating', 3, 1)->default(0.0);

        $table->string('image_url')->nullable();
        $table->boolean('is_popular')->default(false);
        $table->boolean('is_best_today')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
