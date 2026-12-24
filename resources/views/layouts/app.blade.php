<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $dir ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] ?? 'ToolNests Journal' }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Guides and explainers from ToolNests.' }}">
    <meta name="robots" content="{{ $seo['robots'] ?? 'noindex, follow' }}">
    <link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'ToolNests Journal' }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $seo['image'] ?? asset('images/logo.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#f3eee4">
    <meta property="og:image" content="{{ $seo['image'] ?? asset('images/logo.png') }}">
    <link rel="alternate" type="application/rss+xml" title="ToolNests Blog" href="{{ url('/feed.xml') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}?v=ads2">
    @if (config('toolnests.ads.enabled'))
        <meta name="google-adsense-account" content="{{ config('toolnests.ads.client') }}">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('toolnests.ads.client') }}" crossorigin="anonymous"></script>
    @endif
    @if (!empty($seo['article']))
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $seo['article']['title'] ?? $seo['title'],
                'description' => $seo['description'],
                'image' => $seo['image'],
                'datePublished' => $seo['article']['published_at'] ?? null,
                'dateModified' => $seo['article']['updated_at'] ?? null,
                'mainEntityOfPage' => $seo['canonical'],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'ToolNests',
                    'url' => 'https://toolnests.in',
                ],
            ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
</head>
<body>
    <a class="skip-link" href="#content">Skip to content</a>
    <div class="progress" id="read-progress" hidden></div>
    <header class="masthead">
        <div class="wrap masthead-bar">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-header.png') }}?v=theme" alt="ToolNests Blog" width="956" height="308">
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
            <nav id="site-nav" class="site-nav">
                <a href="{{ route('latest') }}">Latest</a>
                <a href="{{ route('trending') }}">Trending</a>
                <a href="{{ route('search') }}">Search</a>
                <a href="https://toolnests.in/blog">Original blog</a>
                <a href="https://toolnests.in">Tools</a>
            </nav>
            <form class="lang-form" method="get" action="{{ route('language') }}">
                <label class="sr-only" for="lang">Language</label>
                <select id="lang" name="lang" onchange="this.form.submit()">
                    <option value="all" @selected(($currentLang ?? 'all') === 'all')>All languages</option>
                    @foreach (($catalog['languages'] ?? []) as $language)
                        <option value="{{ $language['code'] }}" @selected(($currentLang ?? '') === $language['code'])>{{ $language['native'] ?? $language['name'] }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="wrap topic-row">
            @foreach (array_slice($catalog['categories'] ?? [], 0, 10) as $category)
                <a href="{{ route('category', $category['slug']) }}">{{ $category['label'] }}</a>
            @endforeach
        </div>
    </header>

    @include('partials.ad', ['slot' => 'header', 'label' => 'Advertisement'])

    <main id="content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-grid">
            <div>
                <a class="footer-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}?v=theme" alt="ToolNests Blog" width="956" height="362">
                </a>
                <p>Independent reading experience for articles published by ToolNests. Same stories, a calmer page.</p>
            </div>
            <div>
                <p class="footer-label">Read</p>
                <a href="{{ route('latest') }}">Latest</a>
                <a href="{{ route('trending') }}">Trending</a>
                <a href="{{ route('feed') }}">RSS</a>
            </div>
            <div>
                <p class="footer-label">ToolNests</p>
                <a href="https://toolnests.in">Home</a>
                <a href="https://toolnests.in/blog">toolnests.in/blog</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('privacy') }}">Privacy</a>
                <a href="{{ route('terms') }}">Terms</a>
            </div>
            <form class="newsletter" method="post" action="{{ route('newsletter') }}">
                @csrf
                <p class="footer-label">Newsletter</p>
                <label class="sr-only" for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="Email address" required>
                <button type="submit">Subscribe</button>
                @if (session('newsletter'))
                    <p class="form-note">{{ session('newsletter') }}</p>
                @endif
                @error('email')
                    <p class="form-note">{{ $message }}</p>
                @enderror
            </form>
        </div>
    </footer>
    <script src="{{ asset('js/blog.js') }}?v=ads4" defer></script>
</body>
</html>
