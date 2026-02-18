@extends('layouts.app')

@section('title', 'Login - CabaiBot')

@section('content')
<style>
    .auth-container {
        max-width: 450px;
        margin: 80px auto;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }

    .auth-logo {
        text-align: center;
        font-size: 60px;
        margin-bottom: 20px;
    }

    .auth-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .auth-header h2 {
        font-size: 28px;
        color: #667eea;
        margin-bottom: 10px;
    }

    .auth-header p {
        color: #666;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
    }

    .form-control.error {
        border-color: #e74c3c;
    }

    .error-message {
        color: #e74c3c;
        font-size: 12px;
        margin-top: 5px;
    }

    .form-check {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }

    .form-check input {
        margin-right: 8px;
    }

    .form-check label {
        margin: 0;
        font-size: 14px;
        color: #666;
        font-weight: normal;
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
    }

    .auth-footer {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
        color: #666;
    }

    .auth-footer a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }

    .demo-accounts {
        margin-top: 30px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        font-size: 13px;
    }

    .demo-accounts h4 {
        font-size: 14px;
        margin-bottom: 10px;
        color: #667eea;
    }

    .demo-accounts p {
        margin: 5px 0;
        color: #666;
    }
</style>

<div class="auth-container">
    <div class="auth-logo">🌶️</div>
    
    <div class="auth-header">
        <h2>Login ke CabaiBot</h2>
        <p>Masuk untuk mulai berkonsultasi dengan AI</p>
    </div>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   class="form-control @error('email') error @enderror" 
                   value="{{ old('email') }}"
                   placeholder="email@contoh.com"
                   required
                   autofocus>
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   class="form-control @error('password') error @enderror" 
                   placeholder="Masukkan password"
                   required>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-submit">Login</button>
    </form>

    <div class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a>
    </div>

    <div class="demo-accounts">
        <h4>🔑 Akun Demo untuk Testing:</h4>
        <p><strong>Admin:</strong> admin@cabai.id / admin123</p>
        <p><strong>User:</strong> petani@cabai.id / petani123</p>
    </div>
</div>
@endsection
