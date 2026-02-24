@extends('layouts.app')

@php
use App\Models\Message;
@endphp

@section('content')
<div style="max-width: 1200px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            💬 Chat Management
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Manage user conversations and provide support
        </p>
    </div>

    @if($messages->isEmpty())
        <div style="
            background:#f8fafc;
            border-radius:12px;
            border:1px dashed #cbd5e1;
            padding:40px;
            text-align:center;
            color:#64748b;
            font-size:16px;
        ">
            No chat messages yet 😶
        </div>
    @else
        <div style="background:#ffffff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); border:1px solid #e2e8f0; overflow:hidden;">
            <div style="padding:20px; border-bottom:1px solid #e2e8f0;">
                <h2 style="font-size:18px; font-weight:700; color:#0f172a; margin:0;">
                    User Chat Messages
                </h2>
            </div>

            <div style="max-height:600px; overflow-y:auto;">
                @foreach($messages as $message)
                    <div style="padding:16px 20px; border-bottom:1px solid #f1f5f9; display:flex; align-items:flex-start; gap:12px;">
                        <div style="
                            width:40px;
                            height:40px;
                            border-radius:50%;
                            background:#2F6FB2;
                            color:#fff;
                            font-size:16px;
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
                                <span style="font-size:14px; font-weight:700; color:#0f172a;">
                                    {{ $message->user->name_users ?? 'Unknown User' }}
                                </span>
                                <span style="font-size:12px; color:#64748b;">
                                    {{ $message->created_at->diffForHumans() }}
                                </span>
                                @if(!$message->is_read)
                                    <span style="font-size:12px; color:#ef4444; font-weight:600;">
                                        Unread
                                    </span>
                                @endif
                            </div>

                            <p style="font-size:14px; color:#374151; margin:0; line-height:1.4; word-wrap:break-word;">
                                {{ $message->body }}
                            </p>
                        </div>

                        <div style="flex-shrink:0;">
                            <a href="{{ route('admin.chat.show', $message->user_id) }}"
                               style="background:#2F6FB2; color:#fff; border:none; border-radius:6px; padding:6px 12px; font-size:12px; font-weight:600; text-decoration:none; display:inline-block;">
                                Reply
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div style="padding:20px; border-top:1px solid #e2e8f0; text-align:center;">
                {{ $messages->links() }}
            </div>
        </div>
    @endif

</div>
@endsection
