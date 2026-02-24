<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatController extends Controller
{
    public function index()
    {
        $messages = Message::where('user_id', auth()->id())
            ->where('type', 'chat')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('user.chat.index', compact('messages'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'user_id' => auth()->id(),
            'body' => $request->body,
            'sender_type' => 'user',
            'type' => 'chat',
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    public function fetch(): JsonResponse
    {
        $messages = Message::where('user_id', auth()->id())
            ->where('type', 'chat')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'messages' => $messages,
        ]);
    }
}
