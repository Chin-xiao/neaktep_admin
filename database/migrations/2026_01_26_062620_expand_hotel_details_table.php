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
    Schema::table('hotels', function (Blueprint $table) {
        $table->text('description')->nullable();
        $table->json('amenities')->nullable(); // For WiFi, Pool, Gym icons
        $table->integer('room_count')->default(1);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
