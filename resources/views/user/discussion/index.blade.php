@extends('user.layout.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 0 16px;">

    {{-- Header --}}
    <div style="margin: 20px 0 16px 0;">
        <h1 style="font-size: 24px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
            💬 Film Discussions
        </h1>
        <p style="color: #64748b; font-size: 14px;">
            Join the conversation with our movie community
        </p>
    </div>

    {{-- Chat Container --}}
    <div style="
        background: #f8fafc;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        border: 1px solid #e2e8f0;
        height: 520px;
        display: flex;
        flex-direction: column;
    ">
        {{-- Chat Header --}}
        <div style="
            background: linear-gradient(135deg, #2F6FB2 0%, #1e4b8a 100%);
            padding: 14px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        ">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="
                    width: 32px;
                    height: 32px;
                    background: rgba(255, 255, 255, 0.2);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    font-size: 14px;
                ">
                    <i class="fas fa-film"></i>
                </div>
                <div>
                    <h2 style="color: white; font-size: 15px; font-weight: 600; margin: 0;">Movie Lovers Chat</h2>
                    <p style="color: rgba(255, 255, 255, 0.8); font-size: 11px; margin: 2px 0 0 0;">
                        {{ $messages->count() }} messages • {{ auth()->user()->name }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Messages Container --}}
        <div id="chatBox" style="
            flex: 1;
            padding: 12px 16px;
            overflow-y: auto;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 6px;
        ">
            @php $lastId = 0; @endphp

            @foreach($messages as $m)
                @php $lastId = $m->id; @endphp
                
                @php
                    $isCurrentUser = auth()->check() && $m->user_id === auth()->id();
                    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
                @endphp
                
                <div data-id="{{ $m->id }}" style="
                    display: flex;
                    justify-content: {{ $isCurrentUser ? 'flex-end' : 'flex-start' }};
                    max-width: 85%;
                ">
                    <div style="
                        background: {{ $isCurrentUser ? '#2F6FB2' : 'white' }};
                        color: {{ $isCurrentUser ? 'white' : '#1e293b' }};
                        padding: 6px 10px;
                        border-radius: 12px;
                        border-top-{{ $isCurrentUser ? 'right' : 'left' }}-radius: 4px;
                        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
                        position: relative;
                        max-width: 100%;
                    ">
                        {{-- Message Header --}}
                        <div style="
                            display: flex;
                            align-items: center;
                            gap: 6px;
                            margin-bottom: 2px;
                        ">
                            <strong style="
                                font-size: 11px;
                                font-weight: 600;
                                color: {{ $isCurrentUser ? 'rgba(255,255,255,0.9)' : '#2F6FB2' }};
                            ">
                                {{ $m->user->name_users ?? 'Unknown' }}
                            </strong>
                            
                            <span style="
                                color: {{ $isCurrentUser ? 'rgba(255,255,255,0.7)' : '#94a3b8' }};
                                font-size: 10px;
                            ">
                                {{ $m->created_at->format('H:i') }}
                            </span>
                            
                            @if($isCurrentUser)
                                <span style="
                                    color: rgba(255,255,255,0.7);
                                    font-size: 10px;
                                    margin-left: 2px;
                                ">
                                    (You)
                                </span>
                            @endif
                            
                            {{-- Delete Button (Admin) --}}
                            {{-- Delete Button (Admin atau Pemilik Pesan) --}}
@if($isAdmin || $isCurrentUser)
    <form method="POST"
          action="{{ route('messages.destroy', $m) }}"
          onsubmit="return confirm('Delete this message?')"
          style="margin-left: 8px;">
        @csrf
        @method('DELETE')
        <button type="submit"
                style="
                    border: none;
                    background: transparent;
                    color: {{ $isCurrentUser ? 'rgba(255,255,255,0.8)' : '#dc2626' }};
                    padding: 1px 4px;
                    border-radius: 3px;
                    font-size: 9px;
                    cursor: pointer;
                "
                onmouseover="this.style.background='{{ $isCurrentUser ? 'rgba(255,255,255,0.1)' : 'rgba(239,68,68,0.1)' }}'"
                onmouseout="this.style.background='transparent'">
            ✕
        </button>
    </form>
@endif

                        </div>
                        
                        {{-- Message Body --}}
                        <div style="
                            white-space: pre-wrap;
                            line-height: 1.3;
                            font-size: 12px;
                            word-break: break-word;
                        ">
                            {{ $m->body }}
                        </div>
                        
                        {{-- Message Status Indicator (for current user) --}}
                        @if($isCurrentUser)
                            <div style="
                                position: absolute;
                                bottom: 4px;
                                right: 6px;
                            ">
                                <i class="fas fa-check" style="
                                    font-size: 8px;
                                    color: rgba(255,255,255,0.7);
                                "></i>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Input Area --}}
        <div style="
            border-top: 1px solid #e2e8f0;
            background: white;
            padding: 10px 16px;
        ">
            <form method="POST" action="{{ route('user.discussions.messages.store') }}" style="display: flex; gap: 10px; align-items: center;">
                @csrf
                
                <div style="flex: 1; position: relative;">
                    <input id="body"
                           name="body"
                           placeholder="Type your message here..."
                           autocomplete="off"
                           style="
                                width: 100%;
                                border-radius: 18px;
                                padding: 8px 14px;
                                border: 1px solid #e2e8f0;
                                font-size: 13px;
                                outline: none;
                                background: #f8fafc;
                                transition: all 0.2s;
                           "
                           onfocus="this.style.borderColor='#2F6FB2'; this.style.background='white';"
                           onblur="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc';">
                    
                    @error('body')
                        <div style="
                            position: absolute;
                            bottom: -18px;
                            left: 14px;
                            color: #dc2626;
                            font-size: 11px;
                        ">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <button type="submit"
                        style="
                            border: none;
                            border-radius: 50%;
                            width: 36px;
                            height: 36px;
                            background: #2F6FB2;
                            color: white;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            transition: all 0.2s;
                        "
                        onmouseover="this.style.background='#1e4b8a'"
                        onmouseout="this.style.background='#2F6FB2'">
                    <i class="fas fa-paper-plane" style="font-size: 13px;"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Chat Info Footer --}}
    <div style="
        margin-top: 12px;
        padding: 8px 12px;
        background: white;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        font-size: 11px;
        color: #64748b;
        text-align: center;
    ">
        <i class="fas fa-info-circle" style="margin-right: 4px; color: #2F6FB2; font-size: 10px;"></i>
        This is a real-time chat. Messages are automatically refreshed every 2.5 seconds.
    </div>
</div>

{{-- JS kamu TIDAK diubah --}}
<script>
(function() {
    const chatBox = document.getElementById('chatBox');
    const input = document.getElementById('body');

    let lastId = {{ (int) $lastId }};
    chatBox.scrollTop = chatBox.scrollHeight;

    async function poll() {
        try {
            const res = await fetch("{{ route('user.discussions.messages.fetch') }}?after_id=" + lastId, {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            });
            const data = await res.json();

            if (data.messages && data.messages.length) {
                for (const m of data.messages) {
                    lastId = Math.max(lastId, m.id);
                    
                    const isCurrentUser = {{ auth()->check() ? 'true' : 'false' }} && m.user_id === {{ auth()->id() ?? 0 }};
                    
                    const messageContainer = document.createElement('div');
                    messageContainer.style.display = 'flex';
                    messageContainer.style.justifyContent = isCurrentUser ? 'flex-end' : 'flex-start';
                    messageContainer.style.maxWidth = '85%';
                    
                    const messageBubble = document.createElement('div');
                    messageBubble.style.background = isCurrentUser ? '#2F6FB2' : 'white';
                    messageBubble.style.color = isCurrentUser ? 'white' : '#1e293b';
                    messageBubble.style.padding = '6px 10px';
                    messageBubble.style.borderRadius = '12px';
                    messageBubble.style.borderTopRightRadius = isCurrentUser ? '4px' : '12px';
                    messageBubble.style.borderTopLeftRadius = isCurrentUser ? '12px' : '4px';
                    messageBubble.style.boxShadow = '0 1px 2px rgba(0,0,0,0.05)';
                    messageBubble.style.position = 'relative';
                    messageBubble.style.maxWidth = '100%';
                    
                    const header = document.createElement('div');
                    header.style.display = 'flex';
                    header.style.alignItems = 'center';
                    header.style.gap = '6px';
                    header.style.marginBottom = '2px';
                    
                    const nameSpan = document.createElement('span');
                    nameSpan.style.fontSize = '11px';
                    nameSpan.style.fontWeight = '600';
                    nameSpan.style.color = isCurrentUser ? 'rgba(255,255,255,0.9)' : '#2F6FB2';
                    nameSpan.textContent = escapeHtml(m.user.name);
                    
                    const timeSpan = document.createElement('span');
                    timeSpan.style.color = isCurrentUser ? 'rgba(255,255,255,0.7)' : '#94a3b8';
                    timeSpan.style.fontSize = '10px';
                    timeSpan.textContent = escapeHtml(m.created_at);
                    
                    header.appendChild(nameSpan);
                    header.appendChild(timeSpan);
                    
                    if (isCurrentUser) {
                        const youSpan = document.createElement('span');
                        youSpan.style.color = 'rgba(255,255,255,0.7)';
                        youSpan.style.fontSize = '10px';
                        youSpan.style.marginLeft = '2px';
                        youSpan.textContent = '(You)';
                        header.appendChild(youSpan);
                    }
                    
                    const body = document.createElement('div');
                    body.style.whiteSpace = 'pre-wrap';
                    body.style.lineHeight = '1.3';
                    body.style.fontSize = '12px';
                    body.style.wordBreak = 'break-word';
                    body.textContent = m.body;
                    
                    messageBubble.appendChild(header);
                    messageBubble.appendChild(body);
                    
                    if (isCurrentUser) {
                        const statusDiv = document.createElement('div');
                        statusDiv.style.position = 'absolute';
                        statusDiv.style.bottom = '4px';
                        statusDiv.style.right = '6px';
                        
                        const checkIcon = document.createElement('i');
                        checkIcon.className = 'fas fa-check';
                        checkIcon.style.fontSize = '8px';
                        checkIcon.style.color = 'rgba(255,255,255,0.7)';
                        
                        statusDiv.appendChild(checkIcon);
                        messageBubble.appendChild(statusDiv);
                    }
                    
                    messageContainer.appendChild(messageBubble);
                    chatBox.appendChild(messageContainer);
                }

                chatBox.scrollTop = chatBox.scrollHeight;
            }
        } catch (e) {
            console.error('Polling error:', e);
        } finally {
            setTimeout(poll, 2500);
        }
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function(m) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]);
        });
    }

    poll();
    input.focus();
})();
</script>

<style>
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
</style>
@endsection