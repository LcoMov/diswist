<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;

class PaketApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success'=>true,
            'data'=>Package::latest()->get()
        ]);
    }

    public function show($id)
    {
        $paket = Package::find($id);

        if(!$paket){
            return response()->json(['success'=>false,'message'=>'Paket tidak ditemukan'],404);
        }

        return response()->json(['success'=>true,'data'=>$paket]);
    }
}
