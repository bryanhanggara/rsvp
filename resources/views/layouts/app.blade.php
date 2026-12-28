<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda Admin') &mdash; PKSE UNSRI</title>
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
        $initials = $u ? collect(explode(' ', trim($u->name)))->filter()->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') : 'AD';
        $isDash = request()->routeIs('dashboard.admin');
        $isEvent = request()->routeIs('event.*');
        $isRank = request()->routeIs('ranking.index', 'admin.leaderboard.month');
        $isPts = request()->routeIs('admin.pointsByMonth');
        $isAkum = request()->routeIs('admin.total.point.event.perbulan');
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
                    <span>Panel Admin</span>
                </div>
            </div>

            <nav class="sb-nav" aria-label="Menu Admin">
                <div class="sb-label">Administrasi</div>
                <a href="{{ route('dashboard.admin') }}" class="nav-btn {{ $isDash ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg></span>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('event.index') }}" class="nav-btn {{ $isEvent ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg></span>
                    <span>Kelola Acara</span>
                </a>
                <a href="{{ route('admin.members.index') }}" class="nav-btn {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20.5v-1.8a3.7 3.7 0 0 0-3.7-3.7H6.7A3.7 3.7 0 0 0 3 18.7v1.8"/><circle cx="9.5" cy="7.5" r="3.5"/><path d="M21 20.5v-1.8a3.6 3.6 0 0 0-2.7-3.5M15.8 4.2a3.5 3.5 0 0 1 0 6.6"/></svg></span>
                    <span>Kelola Anggota</span>
                </a>
                <a href="{{ route('ranking.index') }}" class="nav-btn {{ request()->routeIs('ranking.index') ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 4.5h11v4.5a5.5 5.5 0 0 1-11 0z"/><path d="M6.5 6.5H4v2a2.5 2.5 0 0 0 2.5 2.5M17.5 6.5H20v2a2.5 2.5 0 0 1-2.5 2.5M12 14.5v4.5M8.5 19h7"/></svg></span>
                    <span>Ranking Periode</span>
                </a>
                <a href="{{ route('admin.leaderboard.month') }}" class="nav-btn {{ request()->routeIs('admin.leaderboard.month') ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v4.8l3.2 1.8"/></svg></span>
                    <span>Leaderboard Bulan</span>
                </a>

                <div class="sb-label">Rekap Poin</div>
                <a href="{{ route('admin.pointsByMonth') }}" class="nav-btn {{ $isPts ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8.5"/><path d="M14.7 9.4a2.8 2.8 0 0 0-2.7-1.4c-1.5 0-2.7.8-2.7 1.9 0 2.1 5.4 1.2 5.4 3.7 0 1.2-1.2 2-2.7 2a3 3 0 0 1-2.9-1.5M12 6.4v11.2"/></svg></span>
                    <span>Poin & Ekspor</span>
                </a>
                <a href="{{ route('admin.total.point.event.perbulan') }}" class="nav-btn {{ $isAkum ? 'active' : '' }}">
                    <span class="ico-box"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3.5" width="16" height="17" rx="2"/><path d="M8 7.5h8M8 12h2M14 12h2M8 16h2M14 16h2"/></svg></span>
                    <span>Akumulasi Poin</span>
                </a>
            </nav>

            <div class="sb-foot">
                @if ($u)
                    <div class="sb-user">
                        <svg class="orn sb-user-orn" aria-hidden="true"><use href="#m-flower"/></svg>
                        <span class="avatar">{{ $initials }}</span>
                        <div style="min-width:0">
                            <strong style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->name }}</strong>
                            <small>Admin Internal</small>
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
                    <h2 class="tb-title">@yield('title', 'Beranda Admin')</h2>
                </div>
                <div class="tb-right">
                    <button type="button" class="sky-toggle" onclick="toggleRsvpTheme()" aria-label="Ganti tema terang atau gelap"></button>
                </div>
            </header>

            <main class="content">
                @yield('main')
            </main>
        </div>

        <nav class="bottom-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard.admin') }}" class="bn-btn {{ $isDash ? 'active' : '' }}">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('event.index') }}" class="bn-btn {{ $isEvent ? 'active' : '' }}">
                <svg class="ico ico-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.2"/><path d="M8 3.2v3.3M16 3.2v3.3M3.5 9.5h17"/></svg>
                <span>Acara</span>
            </a>
            <a href="{{ route('ranking.index') }}" class="bn-btn {{ $isRank ? 'active' : '' }}">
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
