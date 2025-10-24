<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'Loope') }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Memuat semua CSS & JS melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="main-container">
        <div class="left-panel">
            <div class="welcome-text">Welcome back to</div>
            <img src="{{ asset('image/logo.png') }}" alt="Loope Logo" class="logo">
        </div>

        <div class="right-panel">
            <div class="form-header">
                <h1>Masuk Akun</h1>
                <p>Masuk untuk mencari hasil karya kami</p>
            </div>

            {{-- Menampilkan status sesi, contohnya setelah berhasil reset password --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required autofocus>
                    
                    {{-- Menampilkan pesan error jika validasi email gagal --}}
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="current-password">

                    {{-- Menampilkan pesan error jika validasi password gagal --}}
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">Masuk Sekarang</button>
            </form>

            <div class="login-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>