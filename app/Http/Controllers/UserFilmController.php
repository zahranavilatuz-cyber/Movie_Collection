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
    
        $film->load('actors');
        return view('user.films.show', compact('film'));
        
    }

    /**
     * Film favorit berdasarkan yang paling sering dibuka
     * (global semua user digabung)
     */
    public function favorites()
    {
        // Subquery: hitung jumlah view per film
        $popular = FilmView::select('film_id', DB::raw('COUNT(*) as view_count'))
            ->groupBy('film_id');

        // Join ke tabel films lalu urutkan berdasarkan view terbanyak
        $films = Film::joinSub($popular, 'popular', function ($join) {
                $join->on('films.id', '=', 'popular.film_id');
            })
            ->orderByDesc('popular.view_count')
            ->orderBy('films.title')
            ->get(['films.*', 'popular.view_count']);

        return view('user.films.favorites', compact('films'));
    }
}
