@extends('layouts.app')

@section('title', 'Chat dengan CabaiBot')

@push('styles')
<style>
    body { background: #1a1d2e; margin: 0; }
    
    .chat-container {
        display: flex;
        height: 100vh;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Sidebar */
    .sidebar {
        width: 300px;
        background: #22253a;
        border-right: 1px solid #2d3149;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        padding: 20px;
        border-bottom: 1px solid #2d3149;
    }

    .sidebar-header h2 {
        color: #fff;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .btn-new-chat {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .conversation-list {
        flex: 1;
        overflow-y: auto;
        padding: 10px;
    }

    .conversation-item {
        padding: 15px;
        margin-bottom: 5px;
        border-radius: 8px;
        cursor: pointer;
        color: #a5a8b8;
        transition: background 0.2s;
    }

    .conversation-item:hover {
        background: #2d3149;
    }

    .conversation-item.active {
        background: #667eea;
        color: white;
    }

    /* Main Chat Area */
    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #1a1d2e;
    }

    .chat-header {
        padding: 20px;
        background: #22253a;
        border-bottom: 1px solid #2d3149;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-header h1 {
        color: #fff;
        font-size: 24px;
    }

    .user-menu {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .user-name {
        color: #a5a8b8;
    }

    .btn-logout {
        padding: 8px 20px;
        background: #e74c3c;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-admin {
        padding: 8px 20px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 6px;
        text-decoration: none;
    }

    /* Messages Area */
    .messages-container {
        flex: 1;
        overflow-y: auto;
        padding: 30px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .message {
        display: flex;
        gap: 15px;
        max-width: 80%;
    }

    .message.user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .message-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #667eea;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .message.assistant .message-avatar {
        background: #27ae60;
    }

    .message-content {
        background: #22253a;
        padding: 15px 20px;
        border-radius: 15px;
        color: #e0e0e0;
        line-height: 1.6;
    }

    .message.user .message-content {
        background: #667eea;
        color: white;
    }

    .message-time {
        font-size: 11px;
        color: #666;
        margin-top: 5px;
    }

    /* Input Area */
    .chat-input-container {
        padding: 20px;
        background: #22253a;
        border-top: 1px solid #2d3149;
    }

    .chat-input-wrapper {
        display: flex;
        gap: 10px;
    }

    .chat-input {
        flex: 1;
        padding: 15px 20px;
        background: #1a1d2e;
        border: 2px solid #2d3149;
        border-radius: 25px;
        color: white;
        font-size: 15px;
    }

    .chat-input:focus {
        outline: none;
        border-color: #667eea;
    }

    .btn-send {
        padding: 0 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 600;
        font-size: 15px;
    }

    .btn-send:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .typing-indicator {
        display: none;
        padding: 15px 20px;
        background: #22253a;
        border-radius: 15px;
        color: #a5a8b8;
        max-width: 200px;
    }

    .typing-indicator.active {
        display: block;
    }
</style>
@endpush

@section('content')
<div class="chat-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>🌶️ CabaiBot</h2>
            <form action="{{ route('chat.new') }}" method="POST">
                @csrf
                <button type="submit" class="btn-new-chat">+ Percakapan Baru</button>
            </form>
        </div>

        <div class="conversation-list">
            @foreach($conversations as $conv)
                <div class="conversation-item {{ $conv->id == $conversation->id ? 'active' : '' }}"
                     onclick="window.location.href='{{ route('chat.index', ['conversation' => $conv->id]) }}'">
                    <div style="font-weight: 600; margin-bottom: 5px;">{{ $conv->title }}</div>
                    <div style="font-size: 12px; opacity: 0.7;">{{ $conv->last_activity_human }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Main Chat -->
    <div class="chat-main">
        <div class="chat-header">
            <h1>CabaiBot - Asisten Pertanian</h1>
            <div class="user-menu">
                <span class="user-name">{{ Auth::user()->name }}</span>
                
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.users') }}" class="btn-admin">Admin Panel</a>
                @endif
                
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <div class="messages-container" id="messagesContainer">
            @foreach($messages as $message)
                <div class="message {{ $message->role }}">
                    <div class="message-avatar">
                        {{ $message->role === 'user' ? '👤' : '🤖' }}
                    </div>
                    <div>
                        <div class="message-content">{{ $message->content }}</div>
                        <div class="message-time">{{ $message->formatted_time }}</div>
                    </div>
                </div>
            @endforeach

            <div class="message assistant">
                <div class="message-avatar">🤖</div>
                <div class="typing-indicator" id="typingIndicator">
                    CabaiBot sedang mengetik...
                </div>
            </div>
        </div>

        <div class="chat-input-container">
            <form id="chatForm" class="chat-input-wrapper">
                <input type="text" 
                       id="messageInput" 
                       class="chat-input" 
                       placeholder="Tanyakan tentang budidaya cabai..."
                       autocomplete="off"
                       required>
                <button type="submit" id="btnSend" class="btn-send">Kirim</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const conversationId = {{ $conversation->id }};
const messagesContainer = document.getElementById('messagesContainer');
const chatForm = document.getElementById('chatForm');
const messageInput = document.getElementById('messageInput');
const btnSend = document.getElementById('btnSend');
const typingIndicator = document.getElementById('typingIndicator');

// Auto scroll to bottom
function scrollToBottom() {
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}
scrollToBottom();

// Submit handler
chatForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const message = messageInput.value.trim();
    if (!message) return;

    // Disable input
    messageInput.disabled = true;
    btnSend.disabled = true;
    
    // Add user message
    addMessage('user', message);
    messageInput.value = '';
    
    // Show typing indicator
    typingIndicator.classList.add('active');
    scrollToBottom();

    try {
        const response = await fetch('{{ route("chat.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                conversation_id: conversationId,
                message: message
            })
        });

        const data = await response.json();

        if (data.success) {
            // Add AI response
            addMessage('assistant', data.ai_message.content);
        } else {
            addMessage('assistant', '⚠️ Maaf, terjadi kesalahan. Silakan coba lagi.');
        }
    } catch (error) {
        console.error('Error:', error);
        addMessage('assistant', '⚠️ Tidak dapat terhubung ke server.');
    } finally {
        typingIndicator.classList.remove('active');
        messageInput.disabled = false;
        btnSend.disabled = false;
        messageInput.focus();
        scrollToBottom();
    }
});

function addMessage(role, content) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${role}`;
    
    const now = new Date();
    const time = now.getHours().toString().padStart(2, '0') + ':' + 
                 now.getMinutes().toString().padStart(2, '0');
    
    messageDiv.innerHTML = `
        <div class="message-avatar">${role === 'user' ? '👤' : '🤖'}</div>
        <div>
            <div class="message-content">${content}</div>
            <div class="message-time">${time}</div>
        </div>
    `;
    
    messagesContainer.insertBefore(messageDiv, typingIndicator.parentElement);
    scrollToBottom();
}
</script>
@endpush
