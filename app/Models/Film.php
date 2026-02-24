<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'director',
        'release_year',
        'duration',
        'poster',
        'trailer',
        'description',
        'genre_id',
        'country_id'
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function actors()
    {
        return $this->belongsToMany(\App\Models\Actor::class, 'actor_film', 'film_id', 'actor_id');
    }

    public function ratings()
   {
        return $this->hasMany(Rating::class);
   }

    public function averageRating()
   {
        return round($this->ratings()->avg('rating'), 1);
   }

   public function comments()
   {
        return $this->hasMany(\App\Models\Comment::class);
   }

    

}


