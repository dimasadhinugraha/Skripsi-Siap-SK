<footer class="footer-minimal">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-4">
                <a class="navbar-brand d-flex align-items-center mb-3" href="#">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo" height="40" class="me-2">
                    <div class="d-flex flex-column lh-1">
                        <span class="brand-text-main text-white">SIAP SK</span>
                        <span class="brand-text-sub text-white-50">Desa Ciasmara</span>
                    </div>
                </a>
                <p class="text-white-50 mb-4">Mewujudkan tata kelola pemerintahan desa yang transparan, akuntabel, dan
                    berbasis digital untuk kesejahteraan warga.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 offset-lg-1">
                <h6 class="text-white fw-bold mb-4">Navigasi</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('welcome') }}">Beranda</a></li>
                    <li><a href="{{ route('news.index') }}">Berita Desa</a></li>
                    <li><a href="#features">Layanan</a></li>
                    <li><a href="#about">Tentang Kami</a></li>
                </ul>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white fw-bold mb-4">Layanan</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('login') }}">Pengajuan Surat</a></li>
                    <li><a href="{{ route('register') }}">Pendaftaran Warga</a></li>
                    <li><a href="#">Pusat Bantuan</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-bold mb-4">Kontak Kami</h6>
                <ul class="list-unstyled footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Jl. Raya Ciasmara No. 123, Pamijahan, Bogor, Jawa Barat 16810</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>admin@ciasmara.desa.id</span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span>(0251) 123-4567</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom border-top border-secondary pt-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="text-white-50 mb-0 small">&copy; {{ date('Y') }} SIAP SK Desa Ciasmara. Semua hak
                        dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <p class="text-white-50 mb-0 small">Dikembangkan dengan <i class="fas fa-heart text-danger"></i>
                        untuk Desa Ciasmara</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-minimal {
        background: #0f172a !important;
        background: var(--primary, #0f172a) !important;
        padding: 5rem 0 2rem;
        margin-top: 5rem;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 0.9rem;
    }

    .footer-links a:hover {
        color: white;
        padding-left: 5px;
    }

    .footer-contact li {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.25rem;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .footer-contact i {
        color: var(--accent);
        margin-top: 3px;
    }

    .social-link {
        width: 36px;
        height: 36px;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-link:hover {
        background: var(--accent);
        color: white;
        transform: translateY(-3px);
    }
</style>