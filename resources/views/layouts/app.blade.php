@props([
    'title' => null,
    'description' => 'Sistem Informasi Pemetaan Tempat PKL berbasis peta interaktif OpenStreetMap. Jelajahi lokasi perusahaan dan instansi tempat sekolah.',
    'ogImage' => null,
    'canonical' => null,
    'noNavbar' => false,
    'noFooter' => false,
])

@php
    $pageTitle = $title ? $title . ' — PKLMaps' : 'PKLMaps — Pemetaan Tempat PKL';
    $pageDescription = Str::limit(strip_tags($description), 160);
    $pageCanonical = $canonical ?? url()->current();
    $pageImage = $ogImage ?? asset('og-image.svg');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $pageCanonical }}">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:site_name" content="PKLMaps">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $pageCanonical }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageImage }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-900 font-sans min-h-full flex flex-col antialiased">
    @unless($noNavbar)
        <x-navbar />
    @endunless

    <main class="flex-1">
        {{ $slot }}
    </main>

    @unless($noFooter)
        <x-footer />
    @endunless

    @stack('scripts')
</body>
</html>
