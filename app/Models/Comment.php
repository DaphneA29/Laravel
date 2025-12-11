<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Komentar milik satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Komentar ada di satu Berita
    public function news()
    {
        return $this->belongsTo(News::class);
    }
}