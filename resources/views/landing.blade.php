@extends('layouts.app')

@section('title', 'CabaiBot - Asisten AI Pertanian Cabai Indonesia')

@section('content')
<style>
    .landing {
        text-align: center;
        padding: 60px 20px;
        color: white;
    }

    .logo {
        width: 120px;
        height: 120px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        margin: 0 auto 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        backdrop-filter: blur(10px);
    }

    .landing h1 {
        font-size: 48px;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .landing .tagline {
        font-size: 20px;
        margin-bottom: 40px;
        opacity: 0.95;
    }

    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn {
        padding: 15px 40px;
        font-size: 16px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-primary {
        background: white;
        color: #667eea;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }

    .btn-secondary {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 2px solid white;
        backdrop-filter: blur(10px);
    }

    .btn-secondary:hover {
        background: rgba(255,255,255,0.3);
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 80px;
    }

    .feature-card {
        background: rgba(255,255,255,0.15);
        padding: 30px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .feature-card h3 {
        font-size: 24px;
        margin-bottom: 15px;
    }

    .feature-card p {
        font-size: 16px;
        line-height: 1.6;
        opacity: 0.9;
    }

    .feature-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }
</style>

<div class="landing">
    <div class="logo">🌶️</div>
    
    <h1>CabaiBot</h1>
    <p class="tagline">Asisten AI Ahli Pertanian Cabai untuk Petani Indonesia</p>
    
    <div class="cta-buttons">
        <a href="{{ route('register') }}" class="btn btn-primary">Mulai Gratis</a>
        <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">🤖</div>
            <h3>AI Persona</h3>
            <p>AI dengan kepribadian ahli pertanian cabai yang siap membantu Anda 24/7</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💬</div>
            <h3>Kontekstual</h3>
            <p>AI mengingat percakapan sebelumnya untuk memberikan jawaban yang lebih relevan</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🌱</div>
            <h3>Solusi Praktis</h3>
            <p>Dapatkan solusi praktis untuk penanaman, perawatan, hama, dan panen cabai</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Aman & Terpercaya</h3>
            <p>Data percakapan Anda tersimpan aman dengan enkripsi tingkat enterprise</p>
        </div>
    </div>
</div>
@endsection
