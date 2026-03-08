<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'name', 'location', 'latitude', 'longitude', 'image_url', 'price', 'rating',
        'description', 'amenities', 'rooms', 'room_count',
        'is_popular', 'is_best_today', 'is_currently_previewed',
    ];

    protected $casts = [
        'rooms' => 'array',
        'amenities' => 'array',
        'price' => 'double',
        'rating' => 'float',
        'room_count' => 'integer',
        'is_popular' => 'boolean',
        'is_best_today' => 'boolean',
        'is_currently_previewed' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function ($hotel) {
            if (!empty($hotel->rooms) && is_array($hotel->rooms)) {
                // Set main price from the first room in the repeater
                $hotel->price = $hotel->rooms[0]['price'] ?? 0;

                // Calculate total room count
                $hotel->room_count = collect($hotel->rooms)->sum(function ($room) {
                    return (int) ($room['count'] ?? 0);
                });
            }
        });
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
