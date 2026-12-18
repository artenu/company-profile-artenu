@props(['title' => null, 'description' => null, 'page' => 'home'])
@php
    // Public production URL. Kept separate from APP_URL on purpose: the static
    // export strips url('/') from the HTML, but OG / canonical URLs must stay absolute.
    $siteUrl = 'https://artenu.id';
    $locale = app()->getLocale();

    $metaTitle =
        $title ??
        ($locale === 'en'
            ? 'Artha Teknologi — IT Consultant & Software Engineering'
            : 'Artha Teknologi — Konsultan IT & Rekayasa Perangkat Lunak');
    $metaDescription =
        $description ??
        ($locale === 'en'
            ? 'Trusted software engineering and digital transformation partner for startups and enterprises.'
            : 'Mitra rekayasa perangkat lunak dan transformasi digital terpercaya untuk Startup, UKM, Enterprise, dan Pemerintah.');

    // Must match the paths written by `php artisan site:export`.
    $pagePath = $page === 'careers' ? 'careers/' : '';
    $enUrl = $siteUrl . '/' . $pagePath;
    $idUrl = $siteUrl . '/id/' . $pagePath;
    $canonicalUrl = $locale === 'id' ? $idUrl : $enUrl;
    $ogImage = $siteUrl . '/images/og-image.png';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" class="overflow-x-hidden scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        {{ $metaTitle }}
    </title>
    <meta name="description" content="{{ $metaDescription }}">

    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $enUrl }}">
    <link rel="alternate" hreflang="id" href="{{ $idUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $enUrl }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Artenu">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Artenu — Precision Software Solutions to Accelerate Business">
    <meta property="og:locale" content="{{ $locale === 'id' ? 'id_ID' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ $locale === 'id' ? 'en_US' : 'id_ID' }}">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="selection:bg-brand-primary flex min-h-screen flex-col justify-between overflow-x-hidden bg-[#FBFBFA] font-sans text-slate-900 antialiased selection:text-white">

    <x-navbar />

    <main class="flex-grow overflow-x-hidden">
        {{ $slot }}
    </main>

    <x-footer />

</body>

</html>
