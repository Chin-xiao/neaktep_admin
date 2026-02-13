<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

   protected $fillable = ['user_id', 'hotel_id', 'rating', 'comment'];

    // This allows $review->user in your controller to work
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
