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
        // Change existing image_url to text to support long links
        $table->text('image_url')->change();

        // Add thumbnail_url if it's missing but needed by your models
        if (!Schema::hasColumn('hotels', 'thumbnail_url')) {
            $table->text('thumbnail_url')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            //
        });
    }
};
