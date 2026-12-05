<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>labirhin.art</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('imgs/kepala_lobi.webp') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <meta property="og:title" content="labirhin.art // labirhin's official website!">
    <meta property="og:description"
        content="check out labirhin's work, such as: animations, music, videos, and much more!">
    <meta name="description" content="check out labirhin's work, such as: animations, music, videos, and much more!">
    <meta name="twitter:card" content="summary_large_image">
    <!--<meta property="og:image" content="https://maumakanapa.art/static/imgs/maumakanapathumbnail.webp">-->
    <meta name="theme-color" content="#ff9900">
    {{ $head ?? '' }}
    <script src="https://unpkg.com/htmx.org@2.0.4"></script>
    <script src="https://unpkg.com/htmx-ext-head-support@2.0.1/head-support.js"></script>
    <script>
        function onPageReady(fn) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', fn);
            } else {
                fn();
            }
            document.addEventListener('htmx:afterSettle', fn);
        }
    </script>
</head>

<body hx-ext="head-support" hx-boost="true" hx-target="#page-content" hx-select="#page-content" hx-swap="outerHTML">
    <x-nav />

    <div id="page-content">
        {{ $slot }}
        {{ $scripts ?? '' }}
    </div>

    <x-footer />
</body>

</html>