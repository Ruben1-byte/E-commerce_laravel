<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechVault — @yield('title', 'Gadget & Aksesoris Komputer')</title>
    @include('partials.theme')
</head>
<body class="min-h-screen flex flex-col font-sans">
    @php($cartCount = app(\App\Services\CartService::class)->count())

    <header class="bg-graphite sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex flex-col leading-none">
                <span class="tv-logo text-white text-xl">TECH<span class="tv-logo__mark">VAULT</span></span>
                <span class="tv-eyebrow text-steel hidden sm:block">Components &amp; Peripherals</span>
            </a>

            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('products.index') }}" class="tv-eyebrow text-paper hover:text-copper">Katalog</a>

                <a href="{{ route('cart.index') }}" class="tv-eyebrow relative text-paper hover:text-copper">
                    Keranjang
                    @if ($cartCount > 0)
                        <span class="tv-mono absolute -top-3 -right-4 bg-copper text-white text-[10px] rounded-full px-1.5 py-0.5">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="tv-eyebrow text-paper hover:text-copper">Dashboard</a>
                    @else
                        <a href="{{ route('customer.orders.index') }}" class="tv-eyebrow text-paper hover:text-copper">Pesanan</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="tv-eyebrow text-alert hover:opacity-80">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="tv-eyebrow text-paper hover:text-copper">Masuk</a>
                    <a href="{{ route('register') }}" class="tv-btn tv-btn-primary text-sm px-4 py-2 rounded">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-10">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="bg-graphite mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-8 tv-eyebrow text-steel text-center">
            © {{ date('Y') }} TechVault — Gadget &amp; Aksesoris Komputer
        </div>
    </footer>

    @stack('scripts')
</body>
</html>