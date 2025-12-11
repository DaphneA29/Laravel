<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // --- FUNGSI REGISTER ---
public function register(Request $request)
    {
        try {
            // 1. Validasi
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6',
            ]);

            // 2. Bikin User
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
            ]);

            // 3. Token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => 'success',
                'message' => 'Register Berhasil',
                'token' => $token,
                'user' => $user,
            ], 201);

        } catch (\Exception $e) {
            // --- INI AKAN KIRIM ERROR ASLINYA KE FLUTTER ---
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal Register: ' . $e->getMessage(),
            ], 500);
        }
    }

    // --- FUNGSI LOGIN ---
    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek apakah email & password cocok
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil',
                'token' => $token,
                'user' => $user,
            ], 200);
        }

        // 3. Jika Gagal
        return response()->json([
            'message' => 'Email atau Password salah',
        ], 401);
    }
}