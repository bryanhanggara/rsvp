<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') &mdash; PKSE UNSRI</title>
    <link rel="icon" href="{{ asset('img/pkse/logo-pkse.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function(){try{document.documentElement.dataset.theme=localStorage.getItem('pkse_rsvp_theme')==='dark'?'dark':'light';}catch(e){document.documentElement.dataset.theme='light';}})();
    </script>
    <link rel="stylesheet" href="{{ asset('css/pkse-rsvp.css') }}?v={{ file_exists(public_path('css/pkse-rsvp.css')) ? filemtime(public_path('css/pkse-rsvp.css')) : '1' }}">
    @stack('style')
</head>

<body>
    @include('partials.rsvp-ornaments')
    @include('sweetalert::alert')

    @php
        $u = Auth::user();
        $initials = $u ? collect(explode(' ', trim($u->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') : 'BS';
        $isDash = request()->routeIs('dashboard.user', 'show.acara');
        $isHist = request()->routeIs('show.history');
        $isLb = request()->routeIs('user.leaderboard.*');
    @endphp

    <div class="app">
        <div id="sb-overlay" class="sb-overlay" onclick="toggleRsvpSb(false)"></div>

        <aside id="sidebar" class="sidebar">
            <div class="sb-head">
                <div class="sb-logos">
                    <img src="{{ asset('img/pkse/logo-pkse.png') }}" alt="PKSE UNSRI">
                    <span class="sep"></span>
                    <img src="{{ asset('img/pkse/logo-kabinet-suluh-nusa.png') }}" alt="Kabinet Suluh Nusa">
                </div>
                <div class="sb-brand">
                    <strong>PKSE UNSRI</strong>
                    <span>Absensi & RSVP</span>
                </div>
            </div>

            <nav class="sb-nav" aria-label="Menu Beswan">
                <div class="sb-label">Menu Beswan</div>
                <a href="{{ route('dashboard.user') }}" class="nav-btn {{ $isDash ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 11 12 3.8l8.5 7.2V19a1.5 1.5 0 0 1-1.5 1.5h-4.5V15h-5v5.5H5A1.5 1.5 0 0 1 3.5 19z"/></svg></span>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('show.history') }}" class="nav-btn {{ $isHist ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v4.8l3.2 1.8"/></svg></span>
                    <span>Riwayat Absen</span>
                </a>
                <a href="{{ route('user.leaderboard.periode') }}" class="nav-btn {{ $isLb ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 4.5h11v4.5a5.5 5.5 0 0 1-11 0z"/><path d="M6.5 6.5H4v2a2.5 2.5 0 0 0 2.5 2.5M17.5 6.5H20v2a2.5 2.5 0 0 1-2.5 2.5M12 14.5v4.5M8.5 19h7"/></svg></span>
                    <span>Peringkat</span>
                </a>

                @if ($u && in_array(strtoupper($u->role ?? ''), ['INTERNAL', 'ADMIN'], true))
                    <div class="sb-label">Mode Admin</div>
                    <a href="{{ route('dashboard.admin') }}" class="nav-btn nav-switch-admin">
                        <span class="ico-box"><svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg></span>
                        <span>Panel Admin</span>
                        <span class="nav-pill">Admin</span>
                    </a>
                @endif
            </nav>

            <div class="sb-foot">
                @if ($u)
                    <div class="sb-user">
                        <svg class="orn sb-user-orn" aria-hidden="true"><use href="#m-flower"/></svg>
                        <span class="avatar">{{ $initials }}</span>
                        <div style="min-width:0">
                            <strong style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->name }}</strong>
                            <small>{{ $u->departement ?: 'Beswan' }}</small>
                        </div>
                    </div>
                @endif
                <a href="{{ route('profile.edit') }}" class="btn btn-subtle btn-sm btn-block">Profil</a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0">
                    @csrf
                    <button type="submit" class="btn btn-danger-ghost btn-sm btn-block">
                        <svg class="ico ico-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 20H5.5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h4M15.5 16l4-4-4-4M19.5 12H9.5"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="main">
            <div class="bg-orn-layer" aria-hidden="true">
                <svg class="orn orn-top orn-spin" aria-hidden="true"><use href="#ast-ice"/></svg>
                <svg class="orn orn-bot" aria-hidden="true"><use href="#m-bolt"/></svg>
            </div>

            <header class="topbar">
                <div class="tb-left">
                    <button type="button" class="menu-btn" onclick="toggleRsvpSb(true)" aria-label="Buka menu">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M4.5 7h15M4.5 12h15M4.5 17h15"/></svg>
                    </button>
                    <h2 class="tb-title">@yield('title', 'Beranda')</h2>
                </div>
                <div class="tb-right">
                    @if ($u && in_array(strtoupper($u->role ?? ''), ['INTERNAL', 'ADMIN'], true))
                        <a href="{{ route('dashboard.admin') }}" class="tb-admin-pill">Panel Admin &rarr;</a>
                    @endif
                    <button type="button" class="sky-toggle" onclick="toggleRsvpTheme()" aria-label="Ganti tema terang atau gelap"></button>
                </div>
            </header>

            <main class="content">
                @yield('main')
            </main>
        </div>

        <nav class="bottom-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard.user') }}" class="bn-btn {{ $isDash ? 'active' : '' }}">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 11 12 3.8l8.5 7.2V19a1.5 1.5 0 0 1-1.5 1.5h-4.5V15h-5v5.5H5A1.5 1.5 0 0 1 3.5 19z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('show.history') }}" class="bn-btn {{ $isHist ? 'active' : '' }}">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v4.8l3.2 1.8"/></svg>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('user.leaderboard.periode') }}" class="bn-btn {{ $isLb ? 'active' : '' }}">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 4.5h11v4.5a5.5 5.5 0 0 1-11 0z"/><path d="M6.5 6.5H4v2a2.5 2.5 0 0 0 2.5 2.5M17.5 6.5H20v2a2.5 2.5 0 0 1-2.5 2.5M12 14.5v4.5M8.5 19h7"/></svg>
                <span>Peringkat</span>
            </a>
            <button type="button" class="bn-btn" onclick="toggleRsvpSb(true)">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"><path d="M4.5 7h15M4.5 12h15M4.5 17h15"/></svg>
                <span>Menu</span>
            </button>
        </nav>
    </div>

    @include('partials.rsvp-scripts')
    @stack('scripts')
</body>

</html>
