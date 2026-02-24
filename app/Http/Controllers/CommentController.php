<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentLike;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $filmId)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'film_id' => $filmId,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        // Cek apakah user yang login adalah pemilik komentar atau admin
        if (auth()->id() !== $comment->user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }

    public function like($id)
    {
        $comment = Comment::findOrFail($id);

        $existingLike = CommentLike::where('comment_id', $id)
                                   ->where('user_id', auth()->id())
                                   ->first();

        if ($existingLike) {
            $existingLike->delete();
            return back()->with('success', 'Like dihapus!');
        } else {
            CommentLike::create([
                'comment_id' => $id,
                'user_id' => auth()->id(),
            ]);
            return back()->with('success', 'Komentar dilike!');
        }
    }
}
