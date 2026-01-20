<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Actor;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'totalFilm'  => Film::count(),
            'totalGenre' => Genre::count(),
            'totalActor' => Actor::count(),
        ]);
    }
}
