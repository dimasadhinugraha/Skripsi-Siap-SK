<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
            <img src="{{ asset('images/ciasmara.png') }}" alt="Logo" height="40" class="me-2">
            <div class="d-flex flex-column lh-1">
                <span class="brand-text-main">SIAP SK</span>
                <span class="brand-text-sub">Desa Ciasmara</span>
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-3" href="{{ route('welcome') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="{{ route('news.index') }}">Berita</a>
                </li>

                @guest
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-minimal-primary px-4" href="{{ route('register') }}">Daftar</a>
                    </li>
                @else
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-minimal-primary px-4" href="{{ route('dashboard') }}">
                            <i class="fas fa-th-large me-2"></i> Dashboard
                        </a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1rem 0;
        transition: all 0.3s ease;
    }

    .brand-text-main {
        font-weight: 800;
        font-size: 1.25rem;
        color: var(--primary);
        letter-spacing: -0.02em;
    }

    .brand-text-sub {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .nav-link {
        font-weight: 500;
        color: var(--text-main) !important;
        position: relative;
        transition: color 0.2s ease;
    }

    .nav-link:hover {
        color: var(--accent) !important;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1rem;
        right: 1rem;
        height: 2px;
        background: var(--accent);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .nav-link:hover::after {
        transform: scaleX(1);
    }

    .btn-minimal-primary {
        background: var(--primary);
        color: white;
        border-radius: 0.75rem;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-minimal-primary:hover {
        background: var(--accent);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.3);
    }

    @media (max-width: 991px) {
        .navbar-collapse {
            background: white;
            padding: 2rem;
            border-radius: 1.5rem;
            margin-top: 1rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .nav-item {
            width: 100%;
            text-align: center;
            margin: 0.5rem 0;
        }

        .nav-link px-3::after {
            display: none;
        }
    }
</style>