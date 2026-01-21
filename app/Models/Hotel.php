<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    // ADD THIS SECTION:
    protected $fillable = [
        'name',
        'location',
        'price',
        'rating',
        'image_url',
        'is_popular',
        'is_best_today',
    ];
}
