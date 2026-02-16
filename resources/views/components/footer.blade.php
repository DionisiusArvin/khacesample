<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand -->
            <div>
                <a href="{{ url('/') }}" class="navbar-logo" style="margin-bottom: var(--space-4); display: inline-flex;">
                    <img src="{{ asset('images/logo-khace.png') }}" alt="KHACE" class="navbar-logo-img">
                    <span class="navbar-logo-text" style="color: white;">KHACE</span>
                </a>
                <p class="footer-brand-desc">
                    Tempat sempurna untuk menikmati kopi berkualitas, hidangan lezat,
                    dan suasana yang menginspirasi. Reservasi meja online untuk pengalaman terbaik.
                </p>
                <div class="footer-social">
                    <a href="#" aria-label="Instagram">📷</a>
                    <a href="#" aria-label="TikTok">🎵</a>
                    <a href="#" aria-label="WhatsApp">💬</a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-heading">Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/menu') }}">Menu</a></li>
                    <li><a href="{{ url('/reservasi') }}">Reservasi</a></li>
                    <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="footer-heading">Kontak</h4>
                <ul class="footer-links">
                    <li><a href="tel:+62812345678">+62 812-3456-78</a></li>
                    <li><a href="mailto:hello@khace.id">hello@khace.id</a></li>
                    <li><a href="#">Jl. Kopi No. 42, Jakarta</a></li>
                </ul>
            </div>

            <!-- Hours -->
            <div>
                <h4 class="footer-heading">Jam Operasional</h4>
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
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copyright">&copy; {{ date('Y') }} KHACE. All rights reserved.</p>
            <div style="display:flex; gap: var(--space-4);">
                <a href="#" style="color: var(--color-text-muted); font-size: var(--text-xs);">Privacy Policy</a>
                <a href="#" style="color: var(--color-text-muted); font-size: var(--text-xs);">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
