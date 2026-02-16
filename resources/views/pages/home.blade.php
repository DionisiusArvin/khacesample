@extends('layouts.app')

@section('title', 'KHACE - Coffee & Dining Experience')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=1920&q=80" alt="KHACE Cafe Interior">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-glow hero-glow--green"></div>
        <div class="hero-glow hero-glow--accent"></div>

        <div class="hero-content">
            <h1 class="hero-title">Nikmati Kopi, Pilih Mejamu</h1>
            <p class="hero-subtitle">
                Rasakan pengalaman cafe premium dengan reservasi meja online, menu eksklusif, dan suasana yang menginspirasi.
            </p>
            <div class="hero-actions">
                <a href="{{ url('/menu') }}" class="btn btn-primary btn-lg pulse">Lihat Menu</a>
                <a href="{{ url('/reservasi') }}" class="btn btn-secondary btn-lg">Reservasi Meja →</a>
            </div>
        </div>

        <div class="hero-scroll-indicator">
            <span>Scroll ke bawah</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M19 12l-7 7-7-7"/>
            </svg>
        </div>
    </section>

    <!-- Featured Menu -->
    <section class="featured-menu section" x-data>
        <div class="container">
            <div class="menu-header fade-in">
                <h2>Menu <span class="text-green">Unggulan</span></h2>
                <p>Pilihan terbaik dari barista dan chef kami, dibuat dengan bahan-bahan premium.</p>
            </div>

            <div class="featured-scroll">
                @php
                    $featured = [
                        ['id' => 1, 'name' => 'Signature Latte', 'price' => 45000, 'category' => 'Kopi', 'desc' => 'Espresso shot ganda dengan susu oat dan latte art spesial', 'badge' => 'Best Seller', 'image' => 'https://images.unsplash.com/photo-1541167760496-9af0ab2f0624?w=600&q=80'],
                        ['id' => 2, 'name' => 'Matcha Affogato', 'price' => 52000, 'category' => 'Non-Kopi', 'desc' => 'Es krim vanilla dengan shot matcha premium Uji', 'badge' => 'Baru', 'image' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600&q=80'],
                        ['id' => 3, 'name' => 'Truffle Mushroom Pasta', 'price' => 85000, 'category' => 'Makanan', 'desc' => 'Fettuccine homemade dengan saus truffle dan jamur porcini', 'badge' => 'Chef\'s Pick', 'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=600&q=80'],
                        ['id' => 4, 'name' => 'Cold Brew Tonic', 'price' => 42000, 'category' => 'Kopi', 'desc' => 'Cold brew 18 jam dengan tonic water dan irisan jeruk', 'badge' => null, 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&q=80'],
                        ['id' => 5, 'name' => 'Basque Cheesecake', 'price' => 55000, 'category' => 'Dessert', 'desc' => 'Burnt cheesecake ala San Sebastián dengan berry compote', 'badge' => 'Best Seller', 'image' => 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=600&q=80'],
                        ['id' => 6, 'name' => 'Wagyu Burger', 'price' => 120000, 'category' => 'Makanan', 'desc' => 'Patty wagyu A5 dengan brioche bun dan truffle aioli', 'badge' => 'Premium', 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80'],
                    ];
                @endphp

                @foreach($featured as $item)
                    <div class="menu-card fade-in">
                        <div class="menu-card-image">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy">
                            @if($item['badge'])
                                <div class="menu-card-badge">
                                    <span class="badge badge-green">{{ $item['badge'] }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-card-category">{{ $item['category'] }}</div>
                            <h4 class="menu-card-title">{{ $item['name'] }}</h4>
                            <p class="menu-card-desc">{{ $item['desc'] }}</p>
                            <div class="menu-card-footer">
                                <span class="menu-card-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                <button class="menu-card-add"
                                    @click="$store.cart.add({ id: {{ $item['id'] }}, name: '{{ $item['name'] }}', price: {{ $item['price'] }} })"
                                    aria-label="Tambah {{ $item['name'] }}">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center" style="margin-top: var(--space-8);">
                <a href="{{ url('/menu') }}" class="btn btn-secondary">Lihat Semua Menu →</a>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="about-section section">
        <div class="container">
            <div class="about-grid fade-in">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=800&q=80" alt="Suasana KHACE Cafe">
                </div>
                <div>
                    <h2>Tentang <span class="text-green">KHACE</span></h2>
                    <p style="margin-top: var(--space-6); font-size: var(--text-lg);">
                        KHACE bukan sekadar tempat minum kopi. Kami adalah ruang di mana rasa, kreativitas, dan koneksi bertemu.
                    </p>
                    <p>
                        Setiap biji kopi kami seleksi langsung dari perkebunan terbaik Nusantara.
                        Setiap hidangan diramu oleh chef berpengalaman dengan sentuhan kontemporer.
                        Dan setiap meja dirancang untuk kenyamanan Anda — apakah itu untuk bekerja, berkumpul, atau sekadar menikmati momen.
                    </p>
                    <a href="{{ url('/tentang') }}" class="btn btn-secondary" style="margin-top: var(--space-6);">
                        Cerita Kami →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews -->
    <section class="reviews-section section" style="background: var(--color-bg-secondary);">
        <div class="container">
            <div class="reviews-header fade-in">
                <h2>Kata <span class="text-green">Mereka</span></h2>
                <p>Cerita pengalaman dari pelanggan setia kami</p>
            </div>

            <div class="reviews-carousel">
                @php
                    $reviews = [
                        ['name' => 'Anisa R.', 'date' => '2 hari lalu', 'stars' => 5, 'text' => 'Sistem reservasi online-nya sangat membantu! Saya bisa pilih meja dekat jendela favorit saya sebelum datang. Kopi signature latte-nya juara!', 'initial' => 'A'],
                        ['name' => 'Budi S.', 'date' => '1 minggu lalu', 'stars' => 5, 'text' => 'Best cafe in town! Suasananya cozy banget buat kerja. WiFi kencang, stopkontak di setiap meja, dan pastanya enak banget.', 'initial' => 'B'],
                        ['name' => 'Citra D.', 'date' => '2 minggu lalu', 'stars' => 4, 'text' => 'Pre-order lewat website bikin pengalaman makan jadi lebih efisien. Datang langsung disajikan. Inovasi yang keren dari KHACE!', 'initial' => 'C'],
                        ['name' => 'Dian P.', 'date' => '3 minggu lalu', 'stars' => 5, 'text' => 'Acara ulang tahun anak saya di area outdoor KHACE sempurna. Booking meja 6 orang langsung dari HP, super mudah.', 'initial' => 'D'],
                    ];
                @endphp

                @foreach($reviews as $review)
                    <div class="review-card fade-in">
                        <div class="review-card-header">
                            <div class="review-card-avatar">{{ $review['initial'] }}</div>
                            <div>
                                <div class="review-card-name">{{ $review['name'] }}</div>
                                <div class="review-card-date">{{ $review['date'] }}</div>
                            </div>
                        </div>
                        <div class="review-card-stars">
                            @for($i = 0; $i < $review['stars']; $i++) ★ @endfor
                            @for($i = $review['stars']; $i < 5; $i++) ☆ @endfor
                        </div>
                        <p class="review-card-text">"{{ $review['text'] }}"</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="cta-banner">
        <div class="cta-banner-glow cta-banner-glow--left"></div>
        <div class="cta-banner-glow cta-banner-glow--right"></div>
        <div class="container fade-in">
            <h2>Sudah Lapar? ☕</h2>
            <p>Pesan mejamu sekarang dan nikmati pengalaman kuliner terbaik di KHACE.</p>
            <a href="{{ url('/reservasi') }}" class="btn btn-primary btn-lg pulse">Reservasi Sekarang →</a>
        </div>
    </section>
@endsection
