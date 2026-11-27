<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'PT. Kusantara'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/kusantara.css') }}">
    @stack('styles')
</head>

<body class="antialiased">
    <div class="min-h-screen page-wrapper">
        @include('partials.navbar')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            @yield('content')
            {{ $slot ?? '' }}
        </main>

        <!-- Footer -->
        <footer id="kontak">
            <div class="container footer-content">
                <p>&copy; {{ date('Y') }} <strong>PT. Kusantara</strong>. Berkah dalam Setiap Transaksi.</p>
            </div>
        </footer>
    </div>

    <!-- BACKDROP & SLIDE-OVER CART DRAWER -->
    <div class="kusantara-cart-backdrop" id="kusantaraCartBackdrop"></div>
    <aside class="kusantara-cart-drawer" id="kusantaraCartDrawer" aria-label="Daftar Keranjang">
        <div class="kcart-header">
            <h2 class="kcart-title">Keranjang Pesanan</h2>
            <button type="button" class="kcart-close-btn" id="closeCartDrawerBtn" aria-label="Tutup Keranjang">
                &times;
            </button>
        </div>

        <div class="kcart-body" id="kcartBody"></div>

        <div class="kcart-footer">
            <div class="kcart-subtotal-row">
                <span>Subtotal</span>
                <strong id="kcartSubtotalText">Rp0</strong>
            </div>
            <a href="{{ route('checkout.index') }}" class="kcart-checkout-btn is-disabled" id="kcartCheckoutBtn">
                Lanjut ke Checkout <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </aside>

    <!-- Custom JS -->
    <script src="{{ asset('js/kusantara.js') }}"></script>
    @stack('scripts')
</body>

</html>