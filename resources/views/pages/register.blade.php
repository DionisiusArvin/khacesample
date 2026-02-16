@extends('layouts.app')

@section('title', 'Daftar - KHACE')

@section('content')
    <div class="auth-page">
        <!-- Visual Side -->
        <div class="auth-visual">
            <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1200&q=80" alt="KHACE Coffee">
            <div class="auth-visual-overlay">
                <img src="{{ asset('images/logo-khace.png') }}" alt="KHACE" style="width: 60px; height: auto; margin-bottom: var(--space-6);">
                <h2 style="margin-bottom: var(--space-4);">Bergabung dengan KHACE</h2>
                <p style="max-width: 300px; color: rgba(255,255,255,0.8);">Daftar untuk akses penuh, program loyalitas, dan penawaran spesial.</p>
            </div>
        </div>

        <!-- Form Side -->
        <div class="auth-form-side">
            <div class="auth-form-container">
                <a href="{{ url('/') }}" class="navbar-logo" style="margin-bottom: var(--space-8); display: inline-flex;">
                    <img src="{{ asset('images/logo-khace.png') }}" alt="KHACE" class="navbar-logo-img">
                    <span class="navbar-logo-text">KHACE</span>
                </a>

                <h2 class="auth-form-title">Daftar</h2>
                <p class="auth-form-subtitle">Buat akun KHACE baru</p>

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-input" placeholder="John Doe" value="{{ old('name') }}" required>
                        @error('name')
                            <span style="color: #e74c3c; font-size: var(--text-xs); margin-top: var(--space-1); display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">No. HP (WhatsApp)</label>
                        <input type="tel" name="phone" class="form-input" placeholder="0812-3456-7890" value="{{ old('phone') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        @error('email')
                            <span style="color: #e74c3c; font-size: var(--text-xs); margin-top: var(--space-1); display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <span style="color: #e74c3c; font-size: var(--text-xs); margin-top: var(--space-1); display: block;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Buat Akun</button>
                </form>

                <p class="auth-link">
                    Sudah punya akun? <a href="{{ url('/login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
@endsection
