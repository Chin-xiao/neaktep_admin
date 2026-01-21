<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        // Fetches all hotels from PostgreSQL and returns them as JSON
        return response()->json(Hotel::all());
    }
}
