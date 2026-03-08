<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Hotel;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Find the first user in your database
        $user = User::first();

        // 2. Find a hotel to link to
        $hotel = Hotel::first();

        // 3. Safety check: Only create if user and hotel exist
        if ($user && $hotel) {
            Booking::create([
                'user_id' => $user->id, // Now $user is defined!
                'hotel_id' => $hotel->id,
                'total_price' => 1500,
                'status' => 'confirmed',
                'created_at' => now(),
            ]);
        } else {
            $this->command->error('Please create a User and a Hotel before running this seeder!');
        }
    }
}
