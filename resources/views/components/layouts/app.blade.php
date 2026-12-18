@props([
    'title' => 'Rukhumuddin Profile',
    'seo' => [],
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="business">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $seo['title'] ?? $title ?? 'Rukhumuddin Profile' }}</title>

        @if (! empty($seo['description']))
            <meta name="description" content="{{ $seo['description'] }}">
        @endif
        @if (! empty($seo['keywords']))
            <meta name="keywords" content="{{ $seo['keywords'] }}">
        @endif
        @if (! empty($seo['og_title']))
            <meta property="og:title" content="{{ $seo['og_title'] }}">
        @endif
        @if (! empty($seo['og_description']))
            <meta property="og:description" content="{{ $seo['og_description'] }}">
        @endif
        @if (! empty($seo['og_type']))
            <meta property="og:type" content="{{ $seo['og_type'] }}">
        @endif
        @if (! empty($seo['og_image']))
            <meta property="og:image" content="{{ $seo['og_image'] }}">
        @endif
        @if (! empty($seo['twitter_title']))
            <meta name="twitter:card" content="{{ ! empty($seo['twitter_image']) ? 'summary_large_image' : 'summary' }}">
            <meta name="twitter:title" content="{{ $seo['twitter_title'] }}">
        @endif
        @if (! empty($seo['twitter_description']))
            <meta name="twitter:description" content="{{ $seo['twitter_description'] }}">
        @endif
        @if (! empty($seo['twitter_image']))
            <meta name="twitter:image" content="{{ $seo['twitter_image'] }}">
        @endif

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-base-200 text-base-content">
        <div class="min-h-screen">
            {{ $slot }}
        </div>
    </body>
</html>
