@extends('layouts.app')

@section('title', 'Admin - AI Persona')

@push('styles')
<style>
    body { background: #1a1d2e; }
    
    .admin-container {
        background: #22253a;
        border-radius: 15px;
        padding: 30px;
        margin: 30px auto;
        max-width: 1000px;
        color: white;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #2d3149;
    }

    .admin-nav {
        display: flex;
        gap: 15px;
    }

    .admin-nav a, .admin-nav button {
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .admin-nav a.active, .admin-nav button.active {
        background: #667eea;
        color: white;
    }

    .admin-nav a:not(.active), .admin-nav button:not(.active) {
        background: #2d3149;
        color: #a5a8b8;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 600;
        color: #a5a8b8;
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        color: #666;
        font-size: 13px;
    }

    textarea, input[type="number"] {
        width: 100%;
        padding: 15px;
        background: #1a1d2e;
        border: 2px solid #2d3149;
        border-radius: 8px;
        color: white;
        font-size: 14px;
        font-family: 'Courier New', monospace;
    }

    textarea:focus, input[type="number"]:focus {
        outline: none;
        border-color: #667eea;
    }

    .btn-save {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-save:hover {
        opacity: 0.9;
    }
</style>
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1>🤖 AI Persona Settings</h1>
        <div class="admin-nav">
            <a href="{{ route('admin.users') }}">Users</a>
            <a href="{{ route('admin.persona') }}" class="active">AI Persona</a>
            <a href="{{ route('admin.chat') }}">Chat</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: #e74c3c; color: white;">Logout</button>
            </form>
        </div>
    </div>

    <form action="{{ route('admin.persona.update') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>System Persona (Karakter AI)</label>
            <textarea name="system_persona" rows="12" required>{{ $settings->system_persona }}</textarea>
            <small>Instruksi ini menentukan karakter dan cara AI menjawab pertanyaan.</small>
        </div>

        <div class="form-group">
            <label>Max Output Tokens</label>
            <input type="number" 
                   name="max_tokens" 
                   value="{{ $settings->max_tokens }}" 
                   min="100" 
                   max="2048" 
                   required>
            <small>Batas panjang jawaban AI (100-2048). Semakin kecil semakin ringkas.</small>
        </div>

        <div class="form-group">
            <label>Temperature (0-1)</label>
            <input type="number" 
                   name="temperature" 
                   value="{{ $settings->temperature }}" 
                   min="0" 
                   max="1" 
                   step="0.1" 
                   required>
            <small>Kreativitas jawaban. 0.2-0.5 untuk jawaban informatif stabil.</small>
        </div>

        <div class="form-group">
            <label>Context Messages</label>
            <input type="number" 
                   name="context_messages" 
                   value="{{ $settings->context_messages }}" 
                   min="5" 
                   max="20" 
                   required>
            <small>Jumlah pesan sebelumnya yang diingat AI (5-20).</small>
        </div>

        <button type="submit" class="btn-save">💾 Simpan Pengaturan</button>
    </form>
</div>
@endsection
