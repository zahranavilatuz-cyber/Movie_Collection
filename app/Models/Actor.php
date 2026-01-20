<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Actor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_actor',
        'birthdate',
        'gender',
        'photo'
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    // Accessor untuk format tanggal
    public function getFormattedBirthdateAttribute()
    {
        return $this->birthdate->format('d F Y');
    }

    // Accessor untuk usia
    public function getAgeAttribute()
    {
        return Carbon::parse($this->birthdate)->age;
    }

    // Accessor untuk label gender
    public function getGenderLabelAttribute()
    {
        return $this->gender == 'L' ? 'Laki-laki' : 'Perempuan';
    }

    // Accessor untuk icon gender
    public function getGenderIconAttribute()
    {
        return $this->gender == 'L' ? 'fas fa-male' : 'fas fa-female';
    }

    // Accessor untuk warna gender
    public function getGenderColorAttribute()
    {
        return $this->gender == 'L' ? '#2196F3' : '#E91E63';
    }

    public function films()
    {
    return $this->belongsToMany(\App\Models\Film::class, 'actor_film', 'actor_id', 'film_id');
    return $this->belongsToMany(Film::class);
    }

}