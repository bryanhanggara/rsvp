<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Terjadi Kesalahan') &mdash; PKSE UNSRI</title>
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

    <main style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px">
        <div class="panel panel-deco" style="width:100%;max-width:480px;text-align:center;padding:32px 28px">
            <svg class="orn orn-spin" style="width:140px;height:140px;right:-40px;bottom:-42px;opacity:.12" aria-hidden="true"><use href="#ast-ice"/></svg>
            @yield('main')
            <div style="margin-top:20px">
                <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke beranda</a>
            </div>
        </div>
    </main>

    @stack('scripts')
</body>

</html>
