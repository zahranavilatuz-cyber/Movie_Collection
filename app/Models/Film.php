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

     public function getTrailerUrlAttribute()
    {
        if ($this->trailer) {
            return Storage::url($this->trailer);
        }
        return null;
    }

     public function getTrailerPathAttribute()
    {
        if ($this->trailer) {
            return storage_path('app/public/' . $this->trailer);
        }
        return null;
    }

    public function hasTrailerVideo()
    {
        return $this->trailer && Storage::disk('public')->exists($this->trailer);
    }

    public function getTrailerExtensionAttribute()
    {
        if ($this->trailer) {
            return pathinfo($this->trailer, PATHINFO_EXTENSION);
        }
        return null;
    }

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
        return $this->belongsToMany(Actor::class);
    }
}
