<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $selected = $request->query('country');

        // jika belum pilih country, tampilkan semua film
        if (!$selected) {
            $films = Film::with(['country', 'genre'])
                ->latest()
                ->paginate(20);

            return view('user.country.index', compact('films', 'selected'));
        }

        // cari country berdasarkan name_country
        $country = Country::whereRaw('LOWER(name_country) = ?', [strtolower($selected)])->first();

        // kalau country tidak ketemu, tampilkan kosong
        if (!$country) {
            $films = Film::with(['country', 'genre'])
                ->whereRaw('1=0')
                ->paginate(20);

            return view('user.country.index', compact('films', 'selected'));
        }

        // filter film berdasarkan country_id
        $films = Film::with(['country', 'genre'])
            ->where('country_id', $country->id)
            ->latest()
            ->paginate(20);

        return view('user.country.index', compact('films', 'selected'));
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
    public function show(Country $country)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Country $country)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        //
    }
}
