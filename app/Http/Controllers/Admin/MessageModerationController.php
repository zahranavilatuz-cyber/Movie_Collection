<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MessageModerationController extends Controller
{
    public function index()
    {
        $messages = Message::with('user')
            ->where('type', 'chat')
            ->where('sender_type', 'user')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('messages')
                    ->where('sender_type', 'user')
                    ->where('type', 'chat')
                    ->groupBy('user_id');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.chat.index', compact('messages'));
    }

    public function show($userId)
    {
        $messages = Message::where('user_id', $userId)
            ->where('type', 'chat')
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('user_id', $userId)
            ->where('sender_type', 'user')
            ->where('type', 'chat')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('admin.chat.show', compact('messages', 'userId'));
    }

    public function store(Request $request, $userId): JsonResponse
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'user_id' => $userId,
            'body' => $request->body,
            'sender_type' => 'admin',
            'type' => 'chat',
        ]);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    public function fetch($userId): JsonResponse
    {
        $messages = Message::where('user_id', $userId)
            ->where('type', 'chat')
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();


        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Hapus pesan.
     *
     * - Admin boleh hapus pesan siapa saja.
     * - User biasa hanya boleh hapus pesannya sendiri.
     */
    public function destroy(Message $message)
    {
        $user = auth()->user();

        $isAdmin = $user && $user->role === 'admin';
        $isOwner = $user && $user->id === $message->user_id;

        // Kalau bukan admin dan bukan pemilik pesan → dilarang
        if (! $isAdmin && ! $isOwner) {
            abort(403, 'Unauthorized');
        }

        $message->delete();

        return back();
    }
}
