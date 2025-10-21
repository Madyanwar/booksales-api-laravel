<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validator  = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:8'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password) 
        ]);

        if ($user) {
            return response()->json([
            'name' => true,
            'massage' => 'User created successfully',
            'data' => $user
            ], 201);
        }

        return response()->json([
            'succes' => false,
            'massage' => 'User created faild'
        ], 409);
    }


    public function login(Request $request) {
    // 1. Setup validator
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required'
    ]);

    // 2. Cek validator
    if ($validator->fails()) {
        return response()->json($validator->errors(), 422); // Note: The arguments to json() are missing here.
    }
    // 3. Get kredensial dari request
    $credentials = $request->only('email', 'password');

    // 4. Cek isFailed
    if (!$token = auth()->guard('api')->attempt($credentials)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau Password Anda salah!'
        ], 401);
    }
    // 5. Cek isSuccess
    return response()->json([
        'success' => true,
        'message' => 'Login successfully',
        'user' => auth()->guard('api')->user(),
        'token' => $token,
    ], 200);
    }
}
