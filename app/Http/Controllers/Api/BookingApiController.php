<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingApiController extends Controller
{
    // GET /api/booking
    public function index(Request $request)
    {
        // cek booking berdasarkan email
        if ($request->has('email')) {
            $bookings = Booking::where('email', $request->email)->get();
        } else {
            $bookings = Booking::all();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data booking',
            'data' => $bookings
        ]);
    }

    // POST /api/booking
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'travel_date' => 'required|date',
            'package_name' => 'required|string',
            'total_price' => 'required',
            'payment_method' => 'nullable|string'
        ]);

        $booking = Booking::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'travel_date' => $request->travel_date,
            'package_name' => $request->package_name,
            'total_price' => $request->total_price,
            'payment_method' => $request->payment_method ?? 'transfer',
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil',
            'data' => $booking
        ], 201);
    }

    
}
