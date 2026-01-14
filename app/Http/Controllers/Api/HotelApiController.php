<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotel;

class HotelApiController extends Controller
{
    public function index()
{
    $data = \App\Models\Hotel::all();

    return response()->json([
        'success' => true,
        'message' => 'List data hotel',
        'data' => $data
    ]);
}


    public function show($id)
{
    $hotel = \App\Models\Hotel::find($id);

    if (!$hotel) {
        return response()->json([
            'success' => false,
            'message' => 'Hotel tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Detail hotel',
        'data' => $hotel
    ]);
}


    public function search(Request $request)
{
    $keyword = $request->keyword;

    $data = \App\Models\Hotel::where('name', 'like', "%{$keyword}%")
        ->orWhere('description', 'like', "%{$keyword}%")
        ->orWhere('location', 'like', "%{$keyword}%")
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Hasil pencarian hotel',
        'data' => $data
    ]);
}

}
