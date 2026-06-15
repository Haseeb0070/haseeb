<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller {
    public function login(Request $request) {
        $user = User::where('email',$request->email)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            return response(['error'=>'Invalid credentials'],401);
        }
        $user->tokens()->delete();
        return response()->json([
            'message' => 'Login successful',
            'token' => $user->createToken('admin-token')->plainTextToken
        ]);
    }
    }

