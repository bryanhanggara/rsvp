@extends('layouts.auth')

@section('title', 'Masuk')

@section('main')
    <div class="auth-card-head">
        <div>
            <h2>Masuk ke portal</h2>
            <p class="sub">Gunakan akun beswan atau admin internal</p>
        </div>
        <button type="button" class="sky-toggle" onclick="toggleRsvpTheme()" aria-label="Ganti tema terang atau gelap"></button>
    </div>

    @if (session('status'))
        <div class="alert-banner alert-ok">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
            @error('email')
                <div class="err-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
            @error('password')
                <div class="err-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label class="check-row">
                <input type="checkbox" name="remember" id="remember-me" {{ old('remember') ? 'checked' : '' }}>
                <span>Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>

        <div class="auth-links">
            <a href="{{ route('password.request') }}">Lupa password?</a>
            <span>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></span>
        </div>
    </form>
@endsection
