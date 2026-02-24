<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class UserHomeController extends Controller
{
    /**
     * Halaman utama user / public
     * (daftar film + film favorit berdasarkan rating)
     */
    public function index(Request $request)
    {
        $q = $request->query('q');

        // 🔍 Daftar semua film (search + pagination)
        $films = Film::when($q, function ($query, $q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('director', 'like', "%{$q}%");
            })
            ->orderBy('title', 'asc')
            ->paginate(25);

        // ❤️ Film Favorite berdasarkan RATING
        $favoriteFilms = Film::withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->having('ratings_count', '>=', 3)
            ->orderByDesc('ratings_avg_rating')
            ->orderByDesc('ratings_count')
            ->limit(5)
            ->get();

        return view('user.home.home', compact(
            'films',
            'q',
            'favoriteFilms'
        ));
    }
}
