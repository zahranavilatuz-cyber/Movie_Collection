<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    public function index()
    {
        $messages = Message::with('user')
            ->where('type', 'discussion')
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return view('user.discussion.index', compact('messages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
            'sender_type' => 'user', // Mark as discussion
            'type' => 'discussion',
        ]);

        return back();
    }


    public function fetch(Request $request)
    {
        $afterId = (int) $request->query('after_id', 0);

        $messages = Message::with('user')
            ->where('type', 'discussion')
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->take(50)
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'body' => $m->body,
                    'created_at' => $m->created_at->format('d M Y H:i'),
                    'user' => [
                        'name' => $m->user->name_users ?? 'Unknown',
                    ],
                    'can_delete' => auth()->check() && auth()->user()->role === 'admin',
                ];
            });

        return response()->json(['messages' => $messages]);
    }
}
