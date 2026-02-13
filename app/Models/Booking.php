<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id', 'hotel_id', 'check_in', 'check_out', 'total_price', 'status'];

    // 👈 This is the "Magic" that connects Booking to Hotel
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
    protected $casts = [
    'check_in' => 'date',
    'check_out' => 'date',
];
}
