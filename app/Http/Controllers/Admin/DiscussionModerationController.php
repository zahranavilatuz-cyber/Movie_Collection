<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\MessageModerationController;

class DiscussionModerationController extends Controller
{
    public function index()
    {
        // Get distinct user IDs with discussion messages
        $userIds = Message::where('type', 'discussion')
            ->distinct('user_id')
            ->pluck('user_id')
            ->toArray();

        // Paginate the user IDs manually
        $perPage = 10;
        $currentPage = request()->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $paginatedUserIds = array_slice($userIds, $offset, $perPage);

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedUserIds,
            count($userIds),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        // Get users
        $users = \App\Models\User::whereIn('id', $paginatedUserIds)->get()->keyBy('id');

        // Get discussions for these users
        $discussions = [];
        foreach ($paginatedUserIds as $userId) {
            $messages = Message::where('user_id', $userId)
                ->where('type', 'discussion')
                ->orderBy('created_at')
                ->get();
            $discussions[$userId] = $messages;
        }

        return view('admin.discussion.index', compact('paginator', 'users', 'discussions'));
    }

    public function destroy(Message $message)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $message->delete();

        return back();
    }
}
