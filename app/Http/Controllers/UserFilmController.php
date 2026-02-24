<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\FilmView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserFilmController extends Controller
{
    /**
     * Detail film (public)
     * + catat view ke tabel film_views
     */
    public function show(Film $film)
    {
        // Catat kunjungan (view) film
        FilmView::create([
            'film_id' => $film->id,
            'user_id' => auth()->id(), // null kalau guest
        ]);

        // Kalau ada relasi actors, load biar efisien
        $film->load('actors');

        // catat view
        FilmView::create([
        'film_id' => $film->id,
        'user_id' => auth()->id(), // boleh null kalau guest
    ]);
    
       $film = Film::with([
    'ratings',
    'actors',
    'comments.user',
])->findOrFail($film->id);

        $film->load('actors');
        return view('user.films.show', compact('film'));
        
    }

    /**
     * Film favorit berdasarkan rating pengguna tertinggi
     */
    public function favorites()
    {
        $favoriteFilms = Film::withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->having('ratings_count', '>', 0)
            ->orderByDesc('ratings_avg_rating')
            ->orderBy('title')
            ->get();

        return view('user.films.favorites', compact('favoriteFilms'));
    }
}
