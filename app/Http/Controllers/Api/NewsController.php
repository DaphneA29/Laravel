<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Comment;

class NewsController extends Controller
{
    // 1. LIHAT SEMUA BERITA
    public function index()
    {
        $news = News::latest()->get(); // Ambil berita terbaru
        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    // 2. LIHAT DETAIL BERITA + KOMENTARNYA
    public function show($id)
    {
        // Cari berita by ID, sekalian ambil komentarnya & user yg komen
        $news = News::with('comments.user')->find($id);

        if (!$news) {
            return response()->json(['message' => 'Berita tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    // 3. KIRIM KOMENTAR (Wajib Login)
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required'
        ]);

        $comment = Comment::create([
            'user_id' => auth()->user()->id, // Ambil ID user yg sedang login
            'news_id' => $id, // ID Berita yg dikomen
            'content' => $request->input('content')
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Komentar terkirim',
            'data' => $comment
        ]);
    }
}