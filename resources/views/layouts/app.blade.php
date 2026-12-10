@php($b = config('gilbey'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' | '.$b['name'] : $b['name'].' | '.$b['descriptor'].' in '.$b['locality'].', '.$b['region'] }}</title>
    <meta name="description" content="{{ $description ?? 'Custom cabinetry, kitchen transformations, built-ins, range hood surrounds and architectural trim in McDonough and Henry County, Georgia.' }}">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    <meta property="og:title" content="{{ $title ?? $b['name'] }}">
    <meta property="og:description" content="{{ $description ?? $b['tagline'] }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/brand/og-default.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#26332c">
    @unless (app()->isProduction())<meta name="robots" content="noindex, nofollow">@endunless
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.schema')
    @stack('head')
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-linen focus:px-4 focus:py-2">Skip to content</a>
    @include('partials.header')
    <main id="main" class="flex-1">
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>
