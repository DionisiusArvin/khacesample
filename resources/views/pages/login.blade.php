@extends('layouts.app')

@section('title', 'Login - KHACE')

@section('content')
    <div class="auth-page">
        <!-- Visual Side -->
        <div class="auth-visual">
            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=1200&q=80" alt="KHACE Cafe">
            <div class="auth-visual-overlay">
                <img src="{{ asset('images/logo-khace.png') }}" alt="KHACE" style="width: 60px; height: auto; margin-bottom: var(--space-6);">
                <h2 style="margin-bottom: var(--space-4);">Selamat Datang di KHACE</h2>
                <p style="max-width: 300px; color: rgba(255,255,255,0.8);">Login untuk akses reservasi, riwayat pesanan, dan penawaran eksklusif.</p>
            </div>
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <div class="auth-form-container">
                <a href="{{ url('/') }}" class="navbar-logo" style="margin-bottom: var(--space-8); display: inline-flex;">
                    <img src="{{ asset('images/logo-khace.png') }}" alt="KHACE" class="navbar-logo-img">
                    <span class="navbar-logo-text">KHACE</span>
                </a>

                <h2 class="auth-form-title">Login</h2>
                <p class="auth-form-subtitle">Masuk ke akun KHACE Anda</p>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        @error('email')
                            <span style="color: #e74c3c; font-size: var(--text-xs); margin-top: var(--space-1); display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="display: flex; justify-content: space-between;">
                            Password
                            <a href="#" style="font-size: var(--text-xs); color: var(--color-accent);">Lupa password?</a>
                        </label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Login</button>
                </form>

                <div class="auth-divider">atau</div>

                <a href="{{ url('/reservasi') }}" class="btn btn-secondary btn-lg" style="width: 100%;">Lanjut sebagai Tamu</a>

                <p class="auth-link">
                    Belum punya akun? <a href="{{ url('/register') }}">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
@endsection
