@extends('layouts.auth')

@section('title', 'Daftar Beswan')

@section('main')
    <div class="auth-card-head">
        <div>
            <h2>Daftar akun beswan</h2>
            <p class="sub">Lengkapi data diri untuk mulai absensi kegiatan</p>
        </div>
        <button type="button" class="sky-toggle" onclick="toggleRsvpTheme()" aria-label="Ganti tema terang atau gelap"></button>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-grid-2">
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="input @error('name') is-invalid @enderror" placeholder="Nama lengkap" required autofocus>
                @error('name')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                @error('email')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="gen">Gen</label>
                <select id="gen" name="gen" class="input @error('gen') is-invalid @enderror" required>
                    <option value="">Pilih gen</option>
                    @foreach ([7, 8, 9, 10, 11, 12] as $g)
                        <option value="{{ $g }}" {{ old('gen') == $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
                @error('gen')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="angkatan">Tahun angkatan</label>
                <select id="angkatan" name="angkatan" class="input @error('angkatan') is-invalid @enderror" required>
                    <option value="">Pilih angkatan</option>
                    @for ($tahun = 2020; $tahun <= (int) date('Y'); $tahun++)
                        <option value="{{ $tahun }}" {{ old('angkatan') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                    @endfor
                </select>
                @error('angkatan')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="departement">Departemen</label>
                <select id="departement" name="departement" class="input @error('departement') is-invalid @enderror" required>
                    <option value="">Pilih departemen</option>
                    @foreach (['Internal', 'Eksternal', 'Medinfo', 'Riedu', 'EnB'] as $dept)
                        <option value="{{ $dept }}" {{ old('departement') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
                @error('departement')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="comdev">Community Development</label>
                <select id="comdev" name="comdev" class="input @error('comdev') is-invalid @enderror" required>
                    <option value="">Pilih comdev</option>
                    @foreach (['kriwess', 'bank sampah', 'eco enzym', 'Bank Sampah BTN', 'Budidaya Cacing', 'Diwash'] as $cd)
                        <option value="{{ $cd }}" {{ old('comdev') == $cd ? 'selected' : '' }}>{{ $cd }}</option>
                    @endforeach
                </select>
                @error('comdev')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="field">
            <label for="major">Jurusan</label>
            <input id="major" type="text" name="major" value="{{ old('major') }}" class="input @error('major') is-invalid @enderror" placeholder="Contoh: Sistem Informasi" required>
            @error('major')
                <div class="err-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grid-2">
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                @error('password')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi password" required>
                @error('password_confirmation')
                    <div class="err-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar Beswan</button>

        <div class="auth-links" style="justify-content:center">
            <span>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></span>
        </div>
    </form>
@endsection
