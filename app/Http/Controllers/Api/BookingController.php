<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Get all bookings for the logged-in user
     */
    public function index(Request $request)
    {
        try {
            // Filter by authenticated user and include hotel details
            $bookings = Booking::with('hotel')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $bookings
            ]);
        } catch (\Exception $e) {
            Log::error("Fetch Bookings Error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Could not retrieve your bookings.'
            ], 500);
        }
    }

    /**
     * Create a new booking
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'hotel_id'    => 'required|exists:hotels,id',
                'check_in'    => 'required|date|after_or_equal:today',
                'check_out'   => 'required|date|after:check_in',
                'total_price' => 'required|numeric',
            ]);

            $booking = new Booking();
            $booking->user_id = Auth::id();
            $booking->hotel_id = $validated['hotel_id'];
            $booking->check_in = $validated['check_in'];
            $booking->check_out = $validated['check_out'];
            $booking->total_price = $validated['total_price'];
            $booking->status = 'pending'; // Default start status
            $booking->save();

            $booking->load('hotel');

            return response()->json([
                'success' => true,
                'message' => 'Booking successful!',
                'data'    => $booking
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error("Booking Store Error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirm / Update Booking Status
     * Used for the "Confirm Now" button in Flutter
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $booking = Booking::where('user_id', Auth::id())->find($id);

            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found.'], 404);
            }

            // Get status from request (e.g., 'booked' or 'confirmed')
            $newStatus = $request->input('status', 'booked');

            $booking->update(['status' => $newStatus]);

            return response()->json([
                'success' => true,
                'message' => 'Status updated to ' . $newStatus,
                'data'    => $booking->load('hotel')
            ]);
        } catch (\Exception $e) {
            Log::error("Update Status Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Could not update status.'], 500);
        }
    }

    /**
     * Get specific booking detail
     */
    public function show($id)
    {
        try {
            $booking = Booking::with('hotel')->where('user_id', Auth::id())->find($id);

            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
            }

            return response()->json(['success' => true, 'data' => $booking]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error fetching details'], 500);
        }
    }

    /**
     * Cancel a booking (Soft delete by status)
     */
    public function destroy($id)
    {
        try {
            $booking = Booking::where('user_id', Auth::id())->find($id);

            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
            }

            // Ensure we can only cancel if it's still pending
            if ($booking->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Confirmed bookings cannot be cancelled.'
                ], 400);
            }

            $booking->update(['status' => 'cancelled']);

            return response()->json([
                'success' => true,
                'message' => 'Booking cancelled successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error("Cancel Booking Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Could not cancel'], 500);
        }
    }
}
