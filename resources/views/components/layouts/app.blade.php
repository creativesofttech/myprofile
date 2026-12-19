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
        <meta name="author" content="MD Rukhumuddin">

        @if (! empty($seo['robots']))
            <meta name="robots" content="{{ $seo['robots'] }}">
        @endif
        @if (! empty($seo['canonical']))
            <link rel="canonical" href="{{ $seo['canonical'] }}">
        @endif
        @if (! empty($seo['description']))
            <meta name="description" content="{{ $seo['description'] }}">
        @endif
        @if (! empty($seo['keywords']))
            <meta name="keywords" content="{{ $seo['keywords'] }}">
        @endif
        @if (! empty($seo['og_site_name']))
            <meta property="og:site_name" content="{{ $seo['og_site_name'] }}">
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
        @if (! empty($seo['og_url']))
            <meta property="og:url" content="{{ $seo['og_url'] }}">
        @endif
        @if (! empty($seo['og_image']))
            <meta property="og:image" content="{{ $seo['og_image'] }}">
        @endif
        @if (! empty($seo['og_image_secure_url']))
            <meta property="og:image:secure_url" content="{{ $seo['og_image_secure_url'] }}">
        @endif
        @if (! empty($seo['og_image_type']))
            <meta property="og:image:type" content="{{ $seo['og_image_type'] }}">
        @endif
        @if (! empty($seo['og_image_width']))
            <meta property="og:image:width" content="{{ $seo['og_image_width'] }}">
        @endif
        @if (! empty($seo['og_image_height']))
            <meta property="og:image:height" content="{{ $seo['og_image_height'] }}">
        @endif
        @if (! empty($seo['og_image_alt']))
            <meta property="og:image:alt" content="{{ $seo['og_image_alt'] }}">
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
