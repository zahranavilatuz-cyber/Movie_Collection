<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['film_id', 'user_id', 'comment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(CommentLike::class);
    }

    public function isLikedByUser($userId = null)
    {
        $userId = $userId ?: auth()->id();
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function film()
    {
        return $this->belongsTo(Film::class);
    }
}

