<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    /**
     * Home Page - Get latest 10 hotels
     */
    public function index()
    {
        try {
            $hotels = Hotel::latest()->take(10)->get();
            return response()->json([
                'status' => 'success',
                'data' => $hotels
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Search Page - Shows ALL hotels from admin by default
     */
    public function search(Request $request)
    {
        try {
            $query = Hotel::query();

            // 1. Text Search (Name or Location)
            if ($request->filled('search')) {
                $s = $request->input('search');
                $query->where(function($q) use ($s) {
                    $q->where('name', 'ilike', "%$s%")
                      ->orWhere('location', 'ilike', "%$s%");
                });
            }

            // 2. Amenities Search (PostgreSQL fix)
            if ($request->filled('facilities')) {
                $items = explode(',', $request->facilities);
                foreach ($items as $item) {
                    $val = trim($item);
                    if (!empty($val)) {
                        $query->whereRaw('amenities::text ilike ?', ["%{$val}%"]);
                    }
                }
            }

            // If no search is typed, this returns ALL hotels automatically
            $hotels = $query->latest()->get();

            return response()->json([
                'status' => 'success',
                'count' => $hotels->count(),
                'data' => $hotels
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Search failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Detail Page
     */
    public function show($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'Hotel not found'], 404);
        }
        return response()->json(['status' => 'success', 'data' => $hotel]);
    }

    /**
     * Store a Review
     */
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string',
        ]);

        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'Hotel not found'], 404);
        }

        try {
            // Check if user already reviewed
            $existingReview = \App\Models\Review::where('user_id', $request->user()->id)
                                                ->where('hotel_id', $id)
                                                ->first();
            if ($existingReview) {
                return response()->json(['status' => 'error', 'message' => 'You have already reviewed this hotel.'], 400);
            }

            $review = \App\Models\Review::create([
                'user_id' => $request->user()->id,
                'hotel_id' => $id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            // Update hotel rating (optional but good idea)
            $avgRating = \App\Models\Review::where('hotel_id', $id)->avg('rating');
            $hotel->update(['rating' => round($avgRating, 1)]);

            // load user to return name and avatar
            $review->load('user:id,name,avatar');

            return response()->json([
                'status' => 'success',
                'message' => 'Review submitted successfully',
                'data' => $review
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to submit review: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Reviews for a Hotel
     */
    public function getReviews($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'Hotel not found'], 404);
        }

        $reviews = \App\Models\Review::where('hotel_id', $id)
                        ->with('user:id,name,avatar')
                        ->latest()
                        ->get();

        return response()->json([
            'status' => 'success',
            'data' => $reviews
        ]);
    }

    /**
     * Get Rating Summary
     */
    public function getRatingSummary($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'Hotel not found'], 404);
        }

        $reviews = \App\Models\Review::where('hotel_id', $id)->get();
        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0 ? $reviews->avg('rating') : 0;

        $summary = [
            5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0
        ];

        foreach ($reviews as $review) {
            $rating = round($review->rating);
            if (isset($summary[$rating])) {
                $summary[$rating]++;
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'average' => round($averageRating, 1),
                'total' => $totalReviews,
                'breakdown' => $summary
            ]
        ]);
    }
}
