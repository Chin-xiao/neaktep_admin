<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Review;// Ensure you have this model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HotelController extends Controller
{
    /**
     * Home Page / Search Page Init Data
     * Fuels fetchSearchPageData() in Flutter
     */
    public function searchPage()
    {
        $featured = Hotel::where('rating', '>=', 4.5)->limit(5)->get();
        $popular = Hotel::orderBy('rating', 'desc')->limit(10)->get();
        $recent = Hotel::latest()->limit(10)->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'featured_hotels' => $featured,
                'popular_hotels' => $popular,
                'recent_hotels' => $recent,
            ]
        ]);
    }

    /**
     * Main Search & Filter Logic
     */
    public function search(Request $request)
    {
        try {
            $query = Hotel::query();

            if ($request->filled('search')) {
                $s = $request->input('search');
                $query->where(function($q) use ($s) {
                    $q->where('name', 'ilike', "%$s%")
                      ->orWhere('location', 'ilike', "%$s%");
                });
            }

            if ($request->filled('rating')) {
                $query->where('rating', '>=', (float)$request->rating);
            }

            if ($request->filled('facilities')) {
                $items = explode(',', $request->facilities);
                foreach ($items as $item) {
                    $val = trim($item);
                    if (!empty($val)) {
                        // Adjust 'amenities' to match your DB column name
                        $query->whereRaw('amenities::text ilike ?', ["%{$val}%"]);
                    }
                }
            }

            $hotels = $query->latest()->get();

            return response()->json([
                'status' => 'success',
                'count' => $hotels->count(),
                'data' => $hotels
            ]);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Hotel Detail
     */
    public function show($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) return response()->json(['message' => 'Hotel not found'], 404);
        return response()->json(['status' => 'success', 'data' => $hotel]);
    }

    /**
     * Facilities Groups
     * Fuels fetchFacilityGroups() in Flutter
     */
    public function facilities()
    {
        // This structure matches your Flutter FacilityGroup model
        $facilities = [
            [
                'title' => 'Popular Facilities',
                'items' => [
                    ['name' => 'Free WiFi', 'icon' => 'wifi'],
                    ['name' => 'Swimming Pool', 'icon' => 'pool'],
                    ['name' => 'Gym', 'icon' => 'fitness_center'],
                ]
            ],
            [
                'title' => 'Services',
                'items' => [
                    ['name' => '24-hour Front Desk', 'icon' => 'room_service'],
                    ['name' => 'Laundry', 'icon' => 'local_laundry_service'],
                ]
            ]
        ];

        return response()->json(['status' => 'success', 'data' => $facilities]);
    }

    /**
     * Filter Options (Min/Max Price, Locations)
     */
    public function filterOptions()
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'locations' => Hotel::distinct()->pluck('location'),
                'minPrice' => 0,
                'maxPrice' => 5000,
                'facilities' => ['Free WiFi', 'Swimming Pool', 'Gym', 'Air Conditioning', 'Parking'],
                'guestOptions' => ['1 Guest', '2 Guests', '3 Guests', '4+ Guests'],
                'ratings' => [5, 4, 3, 2, 1]
            ]
        ]);
    }

    /**
     * Reviews List
     */
    public function reviews(Request $request)
    {
        // If your Review table has a hotel_id, use: Review::where('hotel_id', $request->hotel_id)
        $reviews = Review::with('user')->latest()->get();
        return response()->json(['status' => 'success', 'data' => $reviews]);
    }

    /**
     * Rating Summary (The 5-star breakdown)
     */
    public function ratingSummary()
    {
        // Static example; replace with DB counts for real logic
        return response()->json([
            'status' => 'success',
            'data' => [
                'average_rating' => 4.8,
                'total_reviews' => 124,
                'breakdown' => [
                    ['stars' => 5, 'count' => 80],
                    ['stars' => 4, 'count' => 30],
                    ['stars' => 3, 'count' => 10],
                    ['stars' => 2, 'count' => 4],
                    ['stars' => 1, 'count' => 0],
                ]
            ]
        ]);
    }
}
