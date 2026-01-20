<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use App\Models\Actor;
use App\Models\Country;
use App\Models\FilmView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::with(['genre', 'country'])->paginate(10);
        return view('admin.film.index', compact('films'));
    }

    public function create()
    {
        $genres    = Genre::all();
        $countries = Country::all();
        $actors    = Actor::orderBy('name_actor')->get();

        return view('admin.film.create', compact('genres', 'countries', 'actors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'director'     => 'required|string|max:255',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'duration'     => 'required|integer|min:1|max:500',
            'description'  => 'nullable|string',
            'genre_id'     => 'required|exists:genres,id',
            'country_id'   => 'required|exists:countries,id',
            'poster'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'trailer'      => 'nullable|mimes:mp4,mov,webm|max:51200',

            // actors (dari actor_names yang dikirim dari form)
            'actor_names'    => 'nullable|string',
        ]);

        // upload poster
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        // upload trailer
        if ($request->hasFile('trailer')) {
            $data['trailer'] = $request->file('trailer')->store('trailers', 'public');
        }

        // simpan film (tanpa actor_names karena bukan kolom di tabel films)
        $film = Film::create(collect($data)->except('actor_names')->toArray());

        // proses actor_names: split by comma, trim, dan cari ID-nya
        $actorIds = [];
        if (!empty($data['actor_names'])) {
            $actorNames = array_map('trim', explode(',', $data['actor_names']));
            foreach ($actorNames as $name) {
                if (!empty($name)) {
                    $actor = Actor::where('name_actor', 'like', $name)->first();
                    if ($actor) {
                        $actorIds[] = $actor->id;
                    }
                }
            }
        }

        // sambungkan actor ke film
        $film->actors()->sync($actorIds);

        return redirect()->route('admin.films.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit(Film $film)
    {
        $genres    = Genre::all();
        $countries = Country::all();
        $actors    = Actor::orderBy('name_actor')->get();

        $film->load('actors');

        return view('admin.film.edit', compact('film', 'genres', 'countries', 'actors'));
    }

    public function update(Request $request, Film $film)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'director'     => 'required|string|max:255',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'duration'     => 'required|integer|min:1|max:500',
            'description'  => 'nullable|string',
            'genre_id'     => 'required|exists:genres,id',
            'country_id'   => 'required|exists:countries,id',
            'poster'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'trailer'      => 'nullable|mimes:mp4,mov,webm|max:51200',

            // actors (dari actor_names)
            'actor_names'    => 'nullable|string',
        ]);

        // upload poster baru
        if ($request->hasFile('poster')) {
            if ($film->poster && Storage::disk('public')->exists($film->poster)) {
                Storage::disk('public')->delete($film->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        // upload trailer baru
        if ($request->hasFile('trailer')) {
            if ($film->trailer && Storage::disk('public')->exists($film->trailer)) {
                Storage::disk('public')->delete($film->trailer);
            }
            $data['trailer'] = $request->file('trailer')->store('trailers', 'public');
        }

        // update film (tanpa actor_names)
        $film->update(collect($data)->except('actor_names')->toArray());

        // proses actor_names: split by comma, trim, dan cari ID-nya
        $actorIds = [];
        if (!empty($data['actor_names'])) {
            $actorNames = array_map('trim', explode(',', $data['actor_names']));
            foreach ($actorNames as $name) {
                if (!empty($name)) {
                    $actor = Actor::where('name_actor', 'like', $name)->first();
                    if ($actor) {
                        $actorIds[] = $actor->id;
                    }
                }
            }
        }

        // update relasi actor
        $film->actors()->sync($actorIds);

        return redirect()->route('admin.films.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function show(Film $film)
    {
        $film->load(['genre', 'country', 'actors']);
        return view('admin.film.show', compact('film'));
    }

    public function favorites()
{
    // Subquery: hitung view per film
    $popular = FilmView::select('film_id', DB::raw('COUNT(*) as view_count'))
        ->groupBy('film_id');

    // Join ke tabel films, urutkan berdasarkan view terbanyak
    $films = Film::joinSub($popular, 'popular', function ($join) {
            $join->on('films.id', '=', 'popular.film_id');
        })
        ->orderByDesc('popular.view_count')
        ->orderBy('films.title')
        ->take(10) // misal top 10
        ->get(['films.*', 'popular.view_count']);

    return view('user.films.favorites', compact('films'));
}

    public function showTrailer(Film $film)
    {
        if (!$film->trailer) {
            abort(404);
        }

        return response()->file(
            storage_path('app/public/' . $film->trailer)
        );
    }

    public function destroy(Film $film)
    {
        if ($film->poster && Storage::disk('public')->exists($film->poster)) {
            Storage::disk('public')->delete($film->poster);
        }

        if ($film->trailer && Storage::disk('public')->exists($film->trailer)) {
            Storage::disk('public')->delete($film->trailer);
        }

        // hapus relasi pivot juga (opsional tapi rapi)
        $film->actors()->detach();

        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
