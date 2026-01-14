<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wisata;

class WisataApiController extends Controller
{
    // GET: /api/wisata
    public function index()
    {
        $wisata = Wisata::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List data wisata',
            'data' => $wisata
        ], 200);
    }

    // GET: /api/wisata/{id}
    public function show($id)
    {
        $wisata = Wisata::find($id);

        if (!$wisata) {
            return response()->json([
                'success' => false,
                'message' => 'Wisata tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail wisata',
            'data' => $wisata
        ], 200);
    }

    // GET: /api/wisata/search?q=parang
    public function search(Request $request)
    {
        $q = $request->query('q');

        $wisata = Wisata::where('nama', 'like', "%$q%")
            ->orWhere('lokasi', 'like', "%$q%")
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian wisata',
            'data' => $wisata
        ], 200);
    }
}
