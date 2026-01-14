<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artikel;

class ArtikelApiController extends Controller
{
    // GET: /api/artikel
    public function index()
    {
        $artikel = Artikel::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List artikel',
            'data' => $artikel
        ], 200);
    }

    // GET: /api/artikel/{id}
    public function show($id)
    {
        $artikel = Artikel::find($id);

        if (!$artikel) {
            return response()->json([
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail artikel',
            'data' => $artikel
        ], 200);
    }

    // GET: /api/artikel/search?q=budaya
    public function search(Request $request)
    {
        $q = $request->query('q');

        $artikel = Artikel::where('judul', 'like', "%$q%")
            ->orWhere('konten', 'like', "%$q%")
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Hasil pencarian artikel',
            'data' => $artikel
        ], 200);
    }
}
