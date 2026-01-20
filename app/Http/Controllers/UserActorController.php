<?php

namespace App\Http\Controllers;

use App\Models\Actor;

class UserActorController extends Controller
{
    public function show(Actor $actor)
    {
        // load film yang pernah dimainkan actor
        $actor->load('films');

        return view('user.actors.show', compact('actor'));
    }
}
