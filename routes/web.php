<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::get('/bikin-user-darurat', function () {
    // 1. Hapus user lama biar bersih (Opsional)
    User::where('email', 'admin@news.com')->delete();

    // 2. Bikin User Baru
    $user = User::create([
        'name' => 'Admin Berita',
        'email' => 'admin@news.com',
        'password' => Hash::make('12345678'), // Passwordnya angka 1 sampai 8
    ]);

    return "SUKSES! User baru dibuat. <br>Email: admin@news.com <br>Pass: 12345678";
});