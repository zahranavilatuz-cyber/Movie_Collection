<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Film;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index(Request $request)
    {
        $selected = $request->query('genre');

        // jika belum pilih genre → tampilkan semua film
        if (!$selected) {
            $films = Film::with(['genre', 'country'])
                ->latest()
                ->paginate(20);

            return view('user.genre.index', compact('films', 'selected'));
        }

        // cari genre berdasarkan name_genre
        $genre = Genre::whereRaw('LOWER(name_genre) = ?', [strtolower($selected)])->first();

        // jika genre tidak ditemukan
        if (!$genre) {
            $films = Film::whereRaw('1=0')->paginate(20);
            return view('user.genre.index', compact('films', 'selected'));
        }

        // filter film berdasarkan genre
        $films = Film::with(['genre', 'country'])
            ->where('genre_id', $genre->id)
            ->latest()
            ->paginate(20);

        return view('user.genre.index', compact('films', 'selected'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Genre $genre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Genre $genre)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Genre $genre)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Genre $genre)
    {
        //
    }
}
