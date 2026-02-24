@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            💬 Recent Discussions
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Manage public user discussions and community conversations
        </p>
    </div>

    @if($paginator->isEmpty())
        <div style="
            background:#f8fafc;
            border-radius:12px;
            border:1px dashed #cbd5e1;
            padding:40px;
            text-align:center;
            color:#64748b;
            font-size:16px;
        ">
            No discussions yet 😶
        </div>
    @else
        @foreach($paginator as $userId)
            @php $user = $users[$userId] ?? null; @endphp
            @if($user)
                <div style="background:#ffffff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); border:1px solid #e2e8f0; margin-bottom:20px; overflow:hidden;">
                    <div style="padding:20px; border-bottom:1px solid #e2e8f0;">
                        <h2 style="font-size:18px; font-weight:700; color:#0f172a; margin:0;">
                            Discussion with {{ $user->name_users }}
                        </h2>
                        <p style="color:#64748b; font-size:12px; margin:4px 0 0 0;">
                            {{ $discussions[$userId]->count() }} messages
                        </p>
                    </div>

                    <div style="max-height:400px; overflow-y:auto; padding:16px;">
                        @foreach($discussions[$userId] as $message)
                            @php
                                $isCurrentUser = $message->sender_type === 'user';
                                $isAdmin = auth()->user()->role === 'admin';
                                $canDelete = $isAdmin || ($isCurrentUser && $message->user_id === auth()->id());
                            @endphp
                            <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:12px;">
                                <div style="
                                    width:32px;
                                    height:32px;
                                    border-radius:50%;
                                    background:{{ $isCurrentUser ? '#2F6FB2' : '#10b981' }};
                                    color:#fff;
                                    font-size:14px;
                                    font-weight:700;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    flex-shrink:0;
                                ">
                                    {{ strtoupper(substr($message->user->name_users ?? 'U', 0, 1)) }}
                                </div>

                                <div style="flex:1; min-width:0;">
                                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                                        <span style="font-size:13px; font-weight:600; color:#0f172a;">
                                            {{ $message->user->name_users ?? 'Unknown' }}
                                            @if($isCurrentUser)
                                                <span style="color:#64748b; font-weight:400;">(User)</span>
                                            @else
                                                <span style="color:#10b981; font-weight:400;">(Admin)</span>
                                            @endif
                                        </span>
                                        <span style="font-size:11px; color:#64748b;">
                                            {{ $message->created_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    <p style="font-size:14px; color:#374151; margin:0; line-height:1.4; word-wrap:break-word;">
                                        {{ $message->body }}
                                    </p>
                                </div>

                                @if($canDelete)
                                    <div style="flex-shrink:0;">
                                        <form method="POST" action="{{ route('discussions.messages.destroy', $message) }}"
                                              style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this message?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background:#ef4444; color:#fff; border:none; border-radius:4px; padding:4px 8px; font-size:11px; font-weight:500; cursor:pointer;">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Pagination --}}
        <div style="text-align:center; margin-top:20px;">
            {{ $paginator->links() }}
        </div>
    @endif

</div>
@endsection
