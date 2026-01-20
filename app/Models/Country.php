<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = ['name_country','code'];

    public function films()
    {
        return $this->hasMany(Film::class);
    }
}
