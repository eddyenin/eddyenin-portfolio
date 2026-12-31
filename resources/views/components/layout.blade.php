@props(['title' => null, 'description' => null, 'navigation' => [], 'jsonUrl' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = $title ? $title.' | '.config('portfolio.name') : config('portfolio.name').', '.Str::lcfirst(config('portfolio.role'));
        $pageDescription = $description ?? config('portfolio.tagline').'. '.config('portfolio.intro');
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('portfolio.brand') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#87ceeb">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @if ($jsonUrl)
        <link rel="alternate" type="application/json" href="{{ $jsonUrl }}">
    @endif
    <script>
        try { const t = localStorage.getItem('sky'); if (t) document.documentElement.dataset.theme = t; } catch {}
    </script>
    @if (request()->routeIs('home'))
        <link rel="preload" href="{{ Vite::asset('resources/fonts/dancing-script-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip" href="#main">Skip to content</a>

    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">{{ config('portfolio.brand') }}</a>

        <nav id="menu" class="menu" aria-label="Main">
            @foreach ($navigation as $page)
                <a href="{{ route($page) }}" @if (request()->is($page, "{$page}/*")) aria-current="page" @endif>{{ ucfirst($page) }}</a>
            @endforeach
        </nav>

        <div class="controls">
            @if ($jsonUrl)
                <a class="json-toggle" href="{{ $jsonUrl }}" data-json-toggle>View as JSON</a>
            @endif
            <button class="icon-button" type="button" data-theme-toggle aria-label="Switch between day and night" hidden>
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 4a8 8 0 0 1 0 16z" fill="currentColor"/></svg>
            </button>
            <button class="menu-button" type="button" data-menu-toggle aria-controls="menu" aria-expanded="false" hidden>Menu</button>
        </div>
    </header>

    <main id="main" data-page>{{ $slot }}</main>

    <section class="response" data-response hidden aria-label="JSON response" tabindex="-1">
        <p class="response-status" data-response-status role="status"></p>
        <pre><code data-response-body></code></pre>
    </section>

    <footer class="site-footer">
        <p>{{ config('portfolio.brand') }}, {{ now()->year }}</p>
    </footer>
</body>
</html>
