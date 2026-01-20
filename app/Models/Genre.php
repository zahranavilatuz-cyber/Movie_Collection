<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $fillable = ['name_genre'];

    public function films()
    {
        return $this->hasMany(Film::class);
    }

}
