<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json([
                'success'=>false,
                'message'=>'Email atau password salah'
            ],401);
        }

        $user = Auth::user();

        return response()->json([
            'success'=>true,
            'message'=>'Login berhasil',
            'data'=>[
                'id'=>$user->id,
                'name'=>$user->name,
                'email'=>$user->email,
                'role'=>$user->role
            ]
        ]);
    }
}
