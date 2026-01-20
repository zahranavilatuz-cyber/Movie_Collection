<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageModerationController extends Controller
{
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
