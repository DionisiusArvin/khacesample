<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KHACE - Cafe premium dengan reservasi meja online, menu digital, dan pengalaman kuliner yang tak terlupakan.">
    <title>@yield('title', 'KHACE - Coffee & Dining')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" :class="scrolled ? 'solid' : 'transparent'" x-data="navbar">
        <div class="navbar-inner">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="navbar-logo">
                <img src="{{ asset('images/logo-khace.png') }}" alt="KHACE" class="navbar-logo-img">
                <span class="navbar-logo-text">KHATULISTIWA CENTER</span>
            </a>

            <!-- Desktop Links -->
            <ul class="navbar-links">
                <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ url('/menu') }}" class="{{ request()->is('menu') ? 'active' : '' }}">Menu</a></li>
                <li><a href="{{ url('/reservasi') }}" class="navbar-cta">Reservasi</a></li>
                <li><a href="{{ url('/tentang') }}" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang</a></li>
            </ul>

            <!-- Actions -->
            <div class="navbar-actions">
                <button class="navbar-cart" @click="$store.cart.toggle()" aria-label="Keranjang">
                    🛒
                    <span class="navbar-cart-badge" x-show="$store.cart.count > 0" x-text="$store.cart.count"></span>
                </button>
                <a href="{{ url('/login') }}" class="btn btn-sm btn-secondary">Login</a>

                <!-- Hamburger -->
                <button class="navbar-hamburger" :class="mobileOpen && 'open'" @click="toggleMobile()" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="navbar-mobile-menu" :class="mobileOpen && 'open'">
            <ul>
                <li><a href="{{ url('/') }}" @click="closeMobile()">Beranda</a></li>
                <li><a href="{{ url('/menu') }}" @click="closeMobile()">Menu</a></li>
                <li><a href="{{ url('/reservasi') }}" @click="closeMobile()">Reservasi</a></li>
                <li><a href="{{ url('/tentang') }}" @click="closeMobile()">Tentang</a></li>
                <li><a href="{{ url('/login') }}" @click="closeMobile()">Login</a></li>
            </ul>
        </div>
        <div class="mobile-overlay" :class="mobileOpen && 'open'" @click="closeMobile()"></div>
    </nav>

    <!-- Cart Drawer -->
    <div class="cart-drawer-overlay" :class="$store.cart.open && 'open'" @click="$store.cart.open = false" x-data></div>
    <div class="cart-drawer" :class="$store.cart.open && 'open'" x-data>
        <div class="cart-drawer-header">
            <h3 class="cart-drawer-title">Keranjang</h3>
            <button class="cart-drawer-close" @click="$store.cart.open = false">✕</button>
        </div>
        <div class="cart-drawer-body">
            <template x-if="$store.cart.items.length === 0">
                <div class="cart-empty">
                    <div class="cart-empty-icon">🛒</div>
                    <p>Keranjang masih kosong</p>
                </div>
            </template>
            <template x-for="item in $store.cart.items" :key="item.id">
                <div class="cart-item">
                    <div class="cart-item-info" style="flex:1">
                        <div class="cart-item-name" x-text="item.name"></div>
                        <div class="cart-item-price">Rp <span x-text="$store.cart.formatPrice(item.price)"></span></div>
                        <div class="cart-item-qty">
                            <button @click="$store.cart.decrement(item.id)">−</button>
                            <span x-text="item.qty"></span>
                            <button @click="$store.cart.increment(item.id)">+</button>
                        </div>
                    </div>
                    <button class="cart-item-remove" @click="$store.cart.remove(item.id)">✕</button>
                </div>
            </template>
        </div>
        <div class="cart-drawer-footer" x-show="$store.cart.items.length > 0">
            <div class="cart-total-row">
                <span class="cart-total-label">Total</span>
                <span class="cart-total-value">Rp <span x-text="$store.cart.formatPrice($store.cart.total)"></span></span>
            </div>
            <a href="{{ url('/reservasi') }}" class="btn btn-primary btn-lg cart-checkout-btn" @click="$store.cart.open = false">
                Lanjut ke Reservasi →
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')
</body>
</html>
