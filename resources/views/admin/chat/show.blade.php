@extends('layouts.app')


@section('content')
<div style="max-width: 1000px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <div style="display:flex; align-items:center; gap:16px;">
            <a href="{{ route('admin.chat.index') }}"
               style="color:#64748b; text-decoration:none; font-size:14px;">
                ← Back to Chat Management
            </a>
        </div>
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            💬 Chat with {{ $messages->first()->user->name_users ?? 'User' }}
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Conversation with user ID: {{ $userId }}
        </p>
    </div>

    <div style="background:#ffffff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); border:1px solid #e2e8f0; overflow:hidden;">

        {{-- Chat Messages --}}
        <div id="chat-messages" style="height:500px; overflow-y:auto; padding:20px; background:#f8fafc;">
            @forelse($messages as $message)
                <div style="margin-bottom:16px; display:flex; {{ $message->sender_type == 'admin' ? 'justify-content:flex-end' : 'justify-content:flex-start' }}">
                    <div style="max-width:70%; padding:12px 16px; border-radius:18px; background:{{ $message->sender_type == 'admin' ? '#2F6FB2' : '#e2e8f0' }}; color:{{ $message->sender_type == 'admin' ? '#fff' : '#1e293b' }}; font-size:14px; line-height:1.4;">
                        {{ $message->body }}
                        <div style="font-size:11px; opacity:0.7; margin-top:4px;">
                            {{ $message->created_at->format('M d, H:i') }}
                            @if($message->is_read && $message->sender_type == 'user')
                                <span style="color:#10b981;">✓✓</span>
                            @elseif($message->sender_type == 'user')
                                <span style="color:#6b7280;">✓</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div style="text-align:center; color:#64748b; padding:40px;">
                    <i class="fas fa-comments" style="font-size:48px; margin-bottom:16px; opacity:0.5;"></i>
                    <div>No messages in this conversation yet</div>
                </div>
            @endforelse
        </div>

        {{-- Chat Input --}}
        <div style="padding:20px; border-top:1px solid #e2e8f0; background:#fff;">
            <div style="display:flex; gap:12px;">
                <input type="text"
                       id="message-input"
                       name="body"
                       placeholder="Type your reply..."
                       style="flex:1; padding:12px 16px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; outline:none;"
                       maxlength="1000"
                       required>
                <button type="button"
                        id="send-button"
                        style="padding:12px 20px; background:#2F6FB2; color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer; transition:background 0.2s;">
                    <i class="fas fa-paper-plane"></i> Send Reply
                </button>
            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messageInput = document.getElementById('message-input');
    const chatMessages = document.getElementById('chat-messages');
    const sendButton = document.getElementById('send-button');

    // Scroll to bottom on load
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Submit form
    function sendMessage() {
        const message = messageInput.value.trim();
        if (!message) return;

        // Disable input
        messageInput.disabled = true;
        sendButton.disabled = true;

        fetch('{{ route("admin.chat.store", $userId) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ body: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageInput.value = '';

                // Fetch new messages
                fetchMessages();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send message. Please try again.');
        })
        .finally(() => {
            messageInput.disabled = false;
            sendButton.disabled = false;
            messageInput.focus();
        });
    }

    sendButton.addEventListener('click', function(e) {
        e.preventDefault();
        sendMessage();
    });

    // Allow sending with Enter key
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Fetch messages periodically
    function fetchMessages() {
        fetch('{{ route("admin.chat.fetch", $userId) }}')
        .then(response => response.json())
        .then(data => {
        console.log(data);
            updateChatMessages(data.messages);
        })
        .catch(error => console.error('Error fetching messages:', error));
    }

    function updateChatMessages(messages) {
        const currentMessageCount = chatMessages.querySelectorAll('.message-item').length;
        if (messages.length > currentMessageCount) {
            // Clear and rebuild messages
            chatMessages.innerHTML = '';
            messages.forEach(message => {
                addMessageToChat(message, message.sender_type);
            });
        }
    }

    function addMessageToChat(message, senderType) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'message-item';
        messageDiv.style.cssText = `
            margin-bottom:16px;
            display:flex;
            justify-content:${senderType == 'admin' ? 'flex-end' : 'flex-start'};
        `;

        const bubbleDiv = document.createElement('div');
        bubbleDiv.style.cssText = `
            max-width:70%;
            padding:12px 16px;
            border-radius:18px;
            background:${senderType == 'admin' ? '#2F6FB2' : '#e2e8f0'};
            color:${senderType == 'admin' ? '#fff' : '#1e293b'};
            font-size:14px;
            line-height:1.4;
        `;

        bubbleDiv.innerHTML = `
            ${message.body}
            <div style="font-size:11px; opacity:0.7; margin-top:4px;">
                ${new Date(message.created_at).toLocaleString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                })}
                ${senderType == 'user' && message.is_read ? '<span style="color:#10b981;">✓✓</span>' : senderType == 'user' ? '<span style="color:#6b7280;">✓</span>' : ''}
            </div>
        `;

        messageDiv.appendChild(bubbleDiv);
        chatMessages.appendChild(messageDiv);

        // Scroll to bottom
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Fetch messages every 3 seconds
    setInterval(fetchMessages, 3000);
});
</script>

@endsection
