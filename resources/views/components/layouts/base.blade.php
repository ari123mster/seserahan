@props(['title'])

@php
    $theme = \App\Enums\Theme::current();
@endphp

<!DOCTYPE html>
<html lang="id" data-theme="{{ $theme->value }}" data-mode="light" data-tampilan="daftar">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <meta name="theme-color" content="{{ $theme->chrome() }}" data-light="{{ $theme->chrome() }}" data-dark="{{ $theme->chrome(dark: true) }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Seserahan">
    {{-- Before the stylesheet on purpose: light or dark and list or cards are choices kept on this device, and applying them here means the page never flashes the other one first. --}}
    <script>
        (() => {
            const root = document.documentElement;
            // Storage can be blocked (reading it then throws) or hold a value from an older version; either way fall back to the defaults.
            let saved = {};
            try {
                saved = { mode: localStorage.getItem('seserahan:mode'), tampilan: localStorage.getItem('seserahan:tampilan') };
            } catch {}
            const mode = ['light', 'dark'].includes(saved.mode) ? saved.mode : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            root.dataset.mode = mode;
            root.dataset.tampilan = saved.tampilan === 'kartu' ? 'kartu' : 'daftar';
            const chrome = document.querySelector('meta[name="theme-color"]');
            chrome.content = chrome.dataset[mode];
        })();
    </script>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,600;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Order matters: tokens first, then the base sheet, then the parts that build on it. --}}
    @foreach (['tokens', 'app', 'kotak', 'cards', 'share', 'ornamen'] as $sheet)
        <link rel="stylesheet" href="{{ asset("css/{$sheet}.css") }}?v={{ filemtime(public_path("css/{$sheet}.css")) }}">
    @endforeach
    @foreach (['app', 'share', 'theme'] as $script)
        <script src="{{ asset("js/{$script}.js") }}?v={{ filemtime(public_path("js/{$script}.js")) }}" defer></script>
    @endforeach
</head>
<body {{ $attributes }}>
    {{ $slot }}
</body>
</html>
