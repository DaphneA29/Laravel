<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsController;

// --- RUTE PUBLIK (Bisa diakses siapa aja tanpa login) ---

// 1. Buat Register & Login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Buat ambil daftar berita & detailnya
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);

// --- RUTE PRIVAT (Harus Login / Punya Token) ---
Route::middleware('auth:api')->group(function () {
    
    // 1. Buat Logout
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // 2. Buat Kirim Komentar
    Route::post('/news/{id}/comment', [NewsController::class, 'storeComment']);
    
});