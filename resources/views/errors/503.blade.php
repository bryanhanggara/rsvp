<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Pembaruan &mdash; PKSE UNSRI</title>
    <link rel="icon" href="{{ asset('img/pkse/logo-pkse.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        (function(){try{document.documentElement.dataset.theme=localStorage.getItem('pkse_rsvp_theme')==='dark'?'dark':'light';}catch(e){document.documentElement.dataset.theme='light';}})();
    </script>
    <link rel="stylesheet" href="{{ asset('css/pkse-rsvp.css') }}?v={{ file_exists(public_path('css/pkse-rsvp.css')) ? filemtime(public_path('css/pkse-rsvp.css')) : '1' }}">
</head>
<body style="display:grid;place-items:center;padding:24px;position:relative;overflow:hidden">
    @include('partials.rsvp-ornaments')

    <svg class="orn orn-spin" style="width:260px;height:260px;right:-70px;bottom:-70px;opacity:.12" aria-hidden="true"><use href="#ast-ice"/></svg>
    <svg class="orn" style="width:180px;height:180px;left:-50px;top:40px;opacity:.14" aria-hidden="true"><use href="#m-bolt"/></svg>

    <main class="auth-card" style="max-width:480px;text-align:center;position:relative;z-index:2">
        <div style="display:flex;justify-content:center;align-items:center;gap:12px;margin-bottom:20px">
            <img src="{{ asset('img/pkse/logo-pkse.png') }}" alt="PKSE UNSRI" style="height:36px;width:auto">
            <span style="width:1px;height:24px;background:var(--line-strong)"></span>
            <img src="{{ asset('img/pkse/logo-kabinet-suluh-nusa.png') }}" alt="Kabinet Suluh Nusa" style="height:36px;width:auto">
        </div>

        <span class="status st-PENDING" style="margin-bottom:14px"><span class="dot"></span>Sedang pembaruan</span>
        <h1 style="font-family:var(--font-display);font-size:26px;font-weight:600;margin-bottom:10px">Sistem absensi sedang di-upgrade</h1>
        <p class="secondary" style="font-size:14px;line-height:1.6;margin-bottom:20px">
            Kami sedang memperbarui tampilan dan sistem verifikasi PKSE UNSRI (Kabinet Suluh Nusa) agar lebih cepat dan nyaman digunakan. Silakan kembali beberapa saat lagi.
        </p>

        <div style="display:flex;justify-content:center;gap:10px;align-items:center">
            <button type="button" class="btn btn-primary btn-sm" onclick="location.reload()">Coba muat ulang</button>
            <button type="button" class="sky-toggle" onclick="toggleRsvpTheme()" aria-label="Ganti tema terang atau gelap"></button>
        </div>
    </main>

    @include('partials.rsvp-scripts')
</body>
</html>
