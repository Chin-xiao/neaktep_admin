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
}
