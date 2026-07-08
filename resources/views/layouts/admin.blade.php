<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin TechVault — @yield('title', 'Dashboard')</title>
    @include('partials.theme')
</head>
<body class="min-h-screen bg-paper text-ink font-sans">
    <div class="flex min-h-screen">
        <aside class="w-60 bg-graphite text-paper flex flex-col">
            <div class="h-16 flex items-center px-6 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="tv-logo text-lg text-white">TV<span class="tv-logo__mark">·</span>Admin</a>
            </div>

            @php
                $nav = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'pattern' => 'admin.dashboard'],
                    ['route' => 'admin.brands.index', 'label' => 'Brand', 'pattern' => 'admin.brands.*'],
                    ['route' => 'admin.categories.index', 'label' => 'Kategori', 'pattern' => 'admin.categories.*'],
                    ['route' => 'admin.products.index', 'label' => 'Produk', 'pattern' => 'admin.products.*'],
                    ['route' => 'admin.orders.index', 'label' => 'Pesanan', 'pattern' => 'admin.orders.*'],
                ];
            @endphp

            <nav class="flex-1 py-4 space-y-1 tv-eyebrow">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-6 py-2.5 hover:bg-white/5 {{ request()->routeIs($item['pattern']) ? 'bg-white/5 border-l-2 border-copper text-white' : 'text-steel' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 tv-eyebrow">
                <a href="{{ route('home') }}" class="block px-2 py-1.5 text-steel hover:text-white">← Lihat Toko</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="w-full text-left px-2 py-1.5 text-alert hover:opacity-80">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="h-16 bg-white border-b border-[#D8DAD3] flex items-center justify-between px-8">
                <h1 class="font-display font-semibold">@yield('title', 'Dashboard')</h1>
                <span class="tv-eyebrow">{{ auth()->user()->name }}</span>
            </header>

            <main class="flex-1 p-8">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>