<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;

class UserActorController extends Controller
{
    public function index(Request $request)
    {
        $gender = $request->get('gender');

        $query = Actor::query();

        if ($gender) {
            $query->where('gender', $gender);
        }

        $actors = $query->orderBy('name_actor')->paginate(20);

        return view('user.actors.index', compact('actors', 'gender'));
    }

    public function show(Actor $actor)
    {
        // load film yang pernah dimainkan actor
        $actor->load('films');

        return view('user.actors.show', compact('actor'));
    }
}
