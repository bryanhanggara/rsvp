<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') &mdash; PKSE UNSRI</title>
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

    <section class="auth-split">
        <div class="auth-visual">
            <svg class="orn orn-spin" style="width:240px;height:240px;right:-64px;bottom:-64px;opacity:.2" aria-hidden="true"><use href="#ast-ice"/></svg>
            <svg class="orn" style="width:88px;height:88px;right:40px;top:60px;opacity:.92" aria-hidden="true"><use href="#m-flower"/></svg>
            <svg class="orn" style="width:36px;height:36px;right:144px;top:148px;opacity:.95" aria-hidden="true"><use href="#p-spark"/></svg>

            <div class="auth-logos">
                <img src="{{ asset('img/pkse/logo-pkse.png') }}" alt="Logo PKSE UNSRI">
                <span class="sep"></span>
                <img src="{{ asset('img/pkse/logo-kabinet-suluh-nusa.png') }}" alt="Logo Kabinet Suluh Nusa">
            </div>

            <div class="auth-hero">
                <h1>Absensi dan poin kegiatan beswan PKSE UNSRI</h1>
                <p>Pilih acara, unggah foto bukti kehadiran, dan pantau poin per periode dengan mudah dari HP maupun laptop.</p>
            </div>

            <div class="auth-meta">
                <div><strong>2026/2027</strong><span>Kabinet Suluh Nusa</span></div>
                <div><strong>3 langkah</strong><span>Pilih, upload, selesai</span></div>
                <div><strong>Terintegrasi</strong><span>Rekap otomatis</span></div>
            </div>
        </div>

        <div class="auth-side">
            <div class="auth-card {{ request()->routeIs('register') ? 'wide' : '' }}">
                <div class="auth-mobile-brand">
                    <img src="{{ asset('img/pkse/logo-pkse.png') }}" alt="Logo PKSE UNSRI">
                    <span class="sep"></span>
                    <img src="{{ asset('img/pkse/logo-kabinet-suluh-nusa.png') }}" alt="Logo Kabinet Suluh Nusa">
                    <div>
                        <strong>PKSE UNSRI</strong>
                        <span>Absensi & RSVP Beswan</span>
                    </div>
                </div>

                @yield('main')
            </div>
        </div>
    </section>

    @include('partials.rsvp-scripts')
    @stack('scripts')
</body>

</html>
