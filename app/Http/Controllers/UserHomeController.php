<?php

namespace App\Http\Controllers;

use App\Models\UserHome;
use App\Models\Film;
use App\Models\FilmView;
use Illuminate\Http\Request;

class UserHomeController extends Controller
{
    /**
     * Halaman utama user / public (daftar film + film favorit)
     */
    public function index(Request $request)
    {
        // 🔍 Search query (optional)
        $q = $request->query('q');

        // 🎬 Daftar film utama (dengan search + paginate, urut abjad A-Z)
        $films = Film::when($q, function ($query, $q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('director', 'like', "%{$q}%");
            })
            ->orderBy('title', 'asc')   // ⬅️ di sini ganti dari ->latest()
            ->paginate(25);

        // ❤️ Film Favorite: film yang paling sering dilihat (global)
        $favoriteFilms = Film::select('films.*')
            ->join('film_views', 'films.id', '=', 'film_views.film_id')
            ->groupBy('films.id')
            ->orderByRaw('COUNT(film_views.id) DESC')
            ->limit(5)
            ->get();

        return view('user.home.home', [
            'films'         => $films,
            'q'             => $q,
            'favoriteFilms' => $favoriteFilms,
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(UserHome $userHome)
    {
        //
    }

    public function edit(UserHome $userHome)
    {
        //
    }

    public function update(Request $request, UserHome $userHome)
    {
        //
    }

    public function destroy(UserHome $userHome)
    {
        //
    }
}
