@extends('user.layout.app')

@section('content')
<div style="max-width: 800px; margin: 30px auto; padding: 0 16px;">

    <div style="margin-bottom:20px;">
        <h1 style="font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            💬 Chat with Admin
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Ask questions about films or get help from our admin team
        </p>
    </div>

    <div style="background:#ffffff; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); border:1px solid #e2e8f0; overflow:hidden;">

        {{-- Chat Messages --}}
        <div id="chat-messages" style="height:400px; overflow-y:auto; padding:20px; background:#f8fafc;">
            @forelse($messages as $message)
                <div style="margin-bottom:16px; display:flex; {{ $message->sender_type == 'user' ? 'justify-content:flex-end' : 'justify-content:flex-start' }}">
                    <div style="max-width:70%; padding:12px 16px; border-radius:18px; background:{{ $message->sender_type == 'user' ? '#2F6FB2' : '#e2e8f0' }}; color:{{ $message->sender_type == 'user' ? '#fff' : '#1e293b' }}; font-size:14px; line-height:1.4;">
                        {{ $message->body }}
                        <div style="font-size:11px; opacity:0.7; margin-top:4px;">
                            {{ $message->created_at->format('M d, H:i') }}
                        </div>
                    </div>
                </div>
            @empty
                <div style="text-align:center; color:#64748b; padding:40px;">
                    <i class="fas fa-comments" style="font-size:48px; margin-bottom:16px; opacity:0.5;"></i>
                    <div>Start a conversation with our admin team!</div>
                </div>
            @endforelse
        </div>

        {{-- Chat Input --}}
        <div style="padding:20px; border-top:1px solid #e2e8f0; background:#fff;">
            <form id="chat-form" style="display:flex; gap:12px;">
                @csrf
                <input type="text"
                       id="message-input"
                       name="body"
                       placeholder="Type your message..."
                       style="flex:1; padding:12px 16px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; outline:none;"
                       maxlength="1000"
                       required>
                <button type="submit"
                        style="padding:12px 20px; background:#2F6FB2; color:#fff; border:none; border-radius:8px; font-weight:600; cursor:pointer; transition:background 0.2s;">
                    <i class="fas fa-paper-plane"></i> Send
                </button>
            </form>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const chatMessages = document.getElementById('chat-messages');

    // Scroll to bottom on load
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Submit form
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const message = messageInput.value.trim();
        if (!message) return;

        // Disable input
        messageInput.disabled = true;
        chatForm.querySelector('button').disabled = true;

        fetch('{{ route("user.chat.store") }}', {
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
                // Add message to chat
                addMessageToChat(data.message, 'user');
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
            chatForm.querySelector('button').disabled = false;
            messageInput.focus();
        });
    });

    // Fetch messages periodically
    function fetchMessages() {
        fetch('{{ route("user.chat.fetch") }}')
        .then(response => response.json())
        .then(data => {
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
            justify-content:${senderType == 'user' ? 'flex-end' : 'flex-start'};
        `;

        const bubbleDiv = document.createElement('div');
        bubbleDiv.style.cssText = `
            max-width:70%;
            padding:12px 16px;
            border-radius:18px;
            background:${senderType == 'user' ? '#2F6FB2' : '#e2e8f0'};
            color:${senderType == 'user' ? '#fff' : '#1e293b'};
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
            </div>
        `;

        messageDiv.appendChild(bubbleDiv);
        chatMessages.appendChild(messageDiv);

        // Scroll to bottom
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Fetch messages every 5 seconds
    setInterval(fetchMessages, 5000);
});
</script>

@endsection
