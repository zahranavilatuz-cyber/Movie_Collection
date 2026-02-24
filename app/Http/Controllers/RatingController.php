<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Rating;

class RatingController extends Controller
{
    public function store(Request $request, Film $film)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5'
        ]);

        Rating::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'film_id' => $film->id
            ],
            [
                'rating' => $request->rating
            ]
        );

        return back()->with('success', 'Rating berhasil disimpan!');
    }
}

