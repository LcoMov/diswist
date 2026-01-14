<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kuliner;

class KulinerApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Kuliner::latest()->get()
        ]);
    }

    public function show($id)
    {
        $kuliner = Kuliner::find($id);

        if (!$kuliner) {
            return response()->json(['success'=>false,'message'=>'Kuliner tidak ditemukan'],404);
        }

        return response()->json(['success'=>true,'data'=>$kuliner]);
    }

    public function search(Request $request)
{
    $keyword = $request->keyword;

    $data = \App\Models\Kuliner::where('name', 'like', "%{$keyword}%")
        ->orWhere('description', 'like', "%{$keyword}%")
        ->orWhere('category', 'like', "%{$keyword}%")
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Hasil pencarian kuliner',
        'data' => $data
    ]);
}


}
