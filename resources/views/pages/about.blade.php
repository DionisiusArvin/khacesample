@extends('layouts.app')

@section('title', 'Tentang Kami - KHACE')

@section('content')
    <!-- Hero -->
    <section class="hero" style="min-height: 60vh;">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=1920&q=80" alt="KHACE Cafe">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: var(--text-5xl);">Cerita Kami</h1>
            <p class="hero-subtitle">Di balik setiap cangkir, ada cerita tentang passion, kualitas, dan komunitas.</p>
        </div>
    </section>

    <!-- Story -->
    <section class="about-section section">
        <div class="container">
            <div class="about-grid fade-in">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80" alt="Barista KHACE">
                </div>
                <div>
                    <h2>Lebih dari Sekadar <span class="text-green">Kopi</span></h2>
                    <p style="margin-top: var(--space-6); font-size: var(--text-lg);">
                        KHACE lahir dari kecintaan terhadap kopi berkualitas dan keinginan untuk menciptakan ruang yang menginspirasi.
                    </p>
                    <p>
                        Didirikan pada tahun 2020, kami memulai perjalanan dengan satu misi sederhana: menghadirkan pengalaman cafe yang tak terlupakan. Dari pemilihan biji kopi single-origin terbaik Nusantara hingga pelatihan barista yang intensif, setiap detail kami perhatikan dengan seksama.
                    </p>
                    <p>
                        Hari ini, KHACE telah menjadi rumah kedua bagi para pecinta kopi, pekerja kreatif, dan siapa saja yang menghargai kualitas. Sistem reservasi online kami adalah bagian dari komitmen untuk memberikan kemudahan dan kenyamanan terbaik bagi Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="section" style="background: var(--color-bg-secondary);">
        <div class="container">
            <div class="text-center fade-in" style="margin-bottom: var(--space-12);">
                <h2>Nilai-nilai <span class="text-green">Kami</span></h2>
            </div>
            <div class="grid grid-3" style="gap: var(--space-8);">
                <div class="card fade-in" style="padding: var(--space-8); text-align: center; border:none; background: var(--color-bg-card);">
                    <div style="font-size: var(--text-4xl); margin-bottom: var(--space-4);">☕</div>
                    <h4 style="margin-bottom: var(--space-3);">Kualitas Tanpa Kompromi</h4>
                    <p style="font-size: var(--text-sm);">Setiap biji kopi di-roasting dengan presisi. Setiap hidangan menggunakan bahan-bahan segar pilihan.</p>
                </div>
                <div class="card fade-in" style="padding: var(--space-8); text-align: center; border:none; background: var(--color-bg-card);">
                    <div style="font-size: var(--text-4xl); margin-bottom: var(--space-4);">🤝</div>
                    <h4 style="margin-bottom: var(--space-3);">Komunitas & Koneksi</h4>
                    <p style="font-size: var(--text-sm);">KHACE adalah ruang untuk bertemu, berkolaborasi, dan berbagi momen berharga bersama orang-orang terdekat.</p>
                </div>
                <div class="card fade-in" style="padding: var(--space-8); text-align: center; border:none; background: var(--color-bg-card);">
                    <div style="font-size: var(--text-4xl); margin-bottom: var(--space-4);">🌿</div>
                    <h4 style="margin-bottom: var(--space-3);">Berkelanjutan</h4>
                    <p style="font-size: var(--text-sm);">Kami berkomitmen pada praktik ramah lingkungan, dari kemasan biodegradable hingga mendukung petani kopi lokal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location & Hours -->
    <section class="section">
        <div class="container">
            <div class="about-grid fade-in">
                <div>
                    <h2>Kunjungi <span class="text-green">Kami</span></h2>
                    <p style="margin-top: var(--space-6);">
                        Kami berlokasi strategis di jantung kota, mudah dijangkau dengan transportasi umum maupun kendaraan pribadi. Tersedia area parkir luas.
                    </p>

                    <div style="margin-top: var(--space-6); padding: var(--space-6); background: var(--color-bg-card); border-radius: var(--radius-lg);">
                        <h4 style="font-family: var(--font-body); margin-bottom: var(--space-4);">📍 Alamat</h4>
                        <p style="font-size: var(--text-sm);">Jl. Kopi No. 42, Jakarta Selatan, 12345</p>

                        <h4 style="font-family: var(--font-body); margin-top: var(--space-6); margin-bottom: var(--space-4);">🕐 Jam Operasional</h4>
                        <div class="footer-hours">
                            <div class="footer-hours-row">
                                <span class="footer-hours-day">Senin - Jumat</span>
                                <span class="footer-hours-time">08:00 - 22:00</span>
                            </div>
                            <div class="footer-hours-row">
                                <span class="footer-hours-day">Sabtu</span>
                                <span class="footer-hours-time">09:00 - 23:00</span>
                            </div>
                            <div class="footer-hours-row">
                                <span class="footer-hours-day">Minggu</span>
                                <span class="footer-hours-time">09:00 - 21:00</span>
                            </div>
                        </div>

                        <h4 style="font-family: var(--font-body); margin-top: var(--space-6); margin-bottom: var(--space-4);">📞 Kontak</h4>
                        <p style="font-size: var(--text-sm);">
                            <a href="tel:+62812345678">+62 812-3456-78</a><br>
                            <a href="mailto:hello@khace.id">hello@khace.id</a>
                        </p>
                    </div>
                </div>
                <div style="border-radius: var(--radius-xl); overflow: hidden; min-height: 400px; background: var(--color-bg-card);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2!2d106.82!3d-6.22!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTMnMTIuMCJTIDEwNsKwNDknMTIuMCJF!5e0!3m2!1sid!2sid!4v1"
                        width="100%" height="100%" style="border:0; min-height: 400px;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-banner">
        <div class="cta-banner-glow cta-banner-glow--left"></div>
        <div class="cta-banner-glow cta-banner-glow--right"></div>
        <div class="container fade-in">
            <h2>Siap Berkunjung? ☕</h2>
            <p>Reservasi meja Anda sekarang dan nikmati pengalaman KHACE yang tak terlupakan.</p>
            <a href="{{ url('/reservasi') }}" class="btn btn-primary btn-lg pulse">Reservasi Sekarang →</a>
        </div>
    </section>
@endsection
