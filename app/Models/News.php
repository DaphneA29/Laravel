<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    
    protected $guarded = []; // Izinkan semua kolom diisi

    // Satu berita punya banyak komentar
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}