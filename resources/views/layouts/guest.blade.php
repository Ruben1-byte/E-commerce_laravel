<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechVault — @yield('title', 'Autentikasi')</title>
    @include('partials.theme')
</head>
<body class="min-h-screen bg-paper flex items-center justify-center py-10 px-4 font-sans">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="tv-logo text-2xl text-ink">TECH<span class="tv-logo__mark">VAULT</span></a>
            <p class="tv-eyebrow mt-1">Components &amp; Peripherals</p>
        </div>
        <div class="tv-card rounded p-8">
            @yield('content')
        </div>
    </div>
</body>
</html>