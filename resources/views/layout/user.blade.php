<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sentuhan Manis di Setiap Momen') — Kyra Charm</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('kyra_charm_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Playfair+Display:ital,wght@0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* =========================================================
           KYRA CHARM — "SENTUHAN MANIS DI SETIAP MOMEN"
           Tema: Soft Rose Pink, Pastel Lilac & Pure White
           Font: Playfair Display / Cormorant Garamond + Poppins
           ========================================================= */
        :root {
            --bg: #FAF8FF;
            --surface: #FFFFFF;
            --surface-2: #FDF2F8;
            --surface-lilac: #F3E8FF;
            --ink: #2E1065;
            --ink-body: #1F2937;
            --ink-dim: #6B7280;
            --pink: #EC4899;
            --pink-soft: #F472B6;
            --pink-hover: #DB2777;
            --lilac: #C084FC;
            --lilac-deep: #9333EA;
            --border-soft: #F3E8FF;
            --border-pink: #FBCFE8;
            --shadow-soft: 0 10px 28px -6px rgba(236, 72, 153, 0.12), 0 4px 12px -2px rgba(192, 132, 252, 0.08);
            --shadow-hover: 0 18px 36px -8px rgba(236, 72, 153, 0.2), 0 6px 16px -4px rgba(192, 132, 252, 0.14);
            --font-serif: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
            --font-sans: 'Poppins', sans-serif;

            /* Kompatibilitas variabel utilitas */
            --sun: #EC4899;
            --sun-hover: #DB2777;
            --sun-ink: #DB2777;
            --blue: #C084FC;
            --blue-hover: #9333EA;
            --border: #FBCFE8;
        }

        [data-bs-theme="dark"] {
            --bg: #170F26;
            --surface: #221638;
            --surface-2: #2D1D49;
            --surface-lilac: #342056;
            --ink: #FDF2F8;
            --ink-body: #F3E8FF;
            --ink-dim: #C4B5FD;
            --pink: #F472B6;
            --pink-soft: #F9A8D4;
            --pink-hover: #EC4899;
            --lilac: #C084FC;
            --lilac-deep: #A855F7;
            --border-soft: #3B275E;
            --border-pink: #4C2E78;
            --shadow-soft: 0 12px 30px -6px rgba(0, 0, 0, 0.45);
            --shadow-hover: 0 18px 38px -6px rgba(244, 114, 182, 0.22);
            --sun: #F472B6;
            --sun-hover: #EC4899;
            --sun-ink: #F472B6;
            --blue: #C084FC;
            --blue-hover: #A855F7;
            --border: #4C2E78;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg);
            background-image:
                radial-gradient(circle at 10% 10%, rgba(244, 114, 182, 0.08), transparent 38%),
                radial-gradient(circle at 90% 15%, rgba(192, 132, 252, 0.10), transparent 40%);
            color: var(--ink-body);
            font-family: var(--font-sans);
            font-size: 0.92rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6, .display-5, .display-6 {
            font-family: var(--font-serif);
            font-weight: 700;
            color: var(--ink);
            letter-spacing: -0.01em;
        }

        h1 em, h2 em, h3 em, .brand-clash em, .serif-italic {
            font-family: var(--font-serif);
            font-style: italic;
            font-weight: 600;
            color: var(--pink);
        }

        .issue-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: var(--font-sans);
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            background: var(--surface-lilac);
            color: var(--lilac-deep);
            padding: 4px 12px;
            font-weight: 600;
            border-radius: 999px;
            border: 1px solid var(--border-pink);
        }

        [data-bs-theme="dark"] .issue-badge {
            color: #F3E8FF;
        }

        .mono-tag {
            font-family: var(--font-sans);
            font-size: 0.74rem;
            letter-spacing: 0.08em;
            color: var(--pink);
            text-transform: uppercase;
            font-weight: 600;
        }

        .price-text {
            color: var(--pink);
            font-weight: 700;
            font-family: var(--font-sans);
        }

        /* Navbar Lembut & Elegan */
        .user-navbar {
            background-color: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border-bottom: 1.5px solid var(--border-pink) !important;
            box-shadow: 0 4px 20px rgba(236, 72, 153, 0.06);
            transition: background-color 0.25s ease;
        }

        [data-bs-theme="dark"] .user-navbar {
            background-color: rgba(34, 22, 56, 0.9);
        }

        .brand-clash {
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.55rem;
            line-height: 1.05;
            color: var(--ink);
            white-space: nowrap;
        }

        .brand-tagline {
            font-family: var(--font-sans);
            font-size: 0.7rem;
            color: var(--ink-dim);
            letter-spacing: 0.03em;
        }

        .nav-link {
            font-family: var(--font-sans);
            font-size: 0.86rem;
            font-weight: 500;
            color: var(--ink-body) !important;
            padding: 7px 15px !important;
            border-radius: 999px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .nav-link:hover {
            background-color: var(--surface-2);
            color: var(--pink) !important;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #F472B6, #EC4899);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.28);
        }

        /* Kartu Membulat Lembut (rounded-4) */
        .card {
            background-color: var(--surface);
            color: var(--ink-body);
            border: 1.5px solid var(--border-pink) !important;
            border-radius: 1.25rem !important;
            box-shadow: var(--shadow-soft);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: var(--pink-soft) !important;
        }

        .product-title-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6em;
            line-height: 1.35;
            color: var(--ink);
        }

        /* Tombol Rounded-Pill Feminine */
        .btn {
            font-family: var(--font-sans);
            font-size: 0.84rem;
            font-weight: 600;
            border-radius: 999px !important;
            padding: 0.5rem 1.2rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-sm {
            font-size: 0.78rem;
            padding: 0.36rem 0.95rem;
        }

        .btn-lg {
            font-size: 0.94rem;
            padding: 0.68rem 1.65rem;
        }

        .btn-sun, .btn-pink {
            background: linear-gradient(135deg, #F472B6 0%, #EC4899 100%);
            color: #ffffff !important;
            border: none !important;
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.26);
        }

        .btn-sun:hover, .btn-sun:focus, .btn-pink:hover, .btn-pink:focus {
            background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%);
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(219, 39, 119, 0.35);
        }

        .btn-sun:disabled, .btn-pink:disabled {
            background: #E5E7EB !important;
            color: #9CA3AF !important;
            box-shadow: none !important;
        }

        .btn-accent, .btn-lilac {
            background: linear-gradient(135deg, #C084FC 0%, #9333EA 100%);
            color: #ffffff !important;
            border: none !important;
            box-shadow: 0 6px 16px rgba(192, 132, 252, 0.28);
        }

        .btn-accent:hover, .btn-accent:focus, .btn-lilac:hover {
            background: linear-gradient(135deg, #A855F7 0%, #7E22CE 100%);
            color: #ffffff !important;
            transform: translateY(-1px);
        }

        .btn-outline-accent, .btn-outline-secondary {
            background-color: var(--surface-2);
            color: var(--ink) !important;
            border: 1.5px solid var(--border-pink) !important;
        }

        .btn-outline-accent:hover, .btn-outline-secondary:hover {
            background-color: var(--surface-lilac);
            color: var(--pink-hover) !important;
            border-color: var(--pink-soft) !important;
        }

        .btn-outline-danger {
            background-color: var(--surface);
            color: #E11D48 !important;
            border: 1.5px solid #FECDD3 !important;
        }

        .btn-outline-danger:hover {
            background-color: #E11D48;
            color: #ffffff !important;
            border-color: #E11D48 !important;
        }

        /* Form Input & Select Lembut */
        .form-control, .form-select, .input-group-text {
            font-family: var(--font-sans);
            font-size: 0.86rem;
            background-color: var(--surface);
            color: var(--ink-body);
            border: 1.5px solid var(--border-pink) !important;
            border-radius: 0.9rem !important;
            padding: 0.52rem 0.9rem;
        }

        .input-group > .form-control:not(:first-child),
        .input-group > .form-select:not(:first-child) {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }

        .input-group > .input-group-text:first-child,
        .input-group > .form-control:first-child {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--surface);
            color: var(--ink-body);
            border-color: var(--pink-soft) !important;
            box-shadow: 0 0 0 3px rgba(244, 114, 182, 0.2) !important;
        }

        .badge {
            font-family: var(--font-sans);
            border-radius: 999px !important;
            padding: 0.42em 0.85em;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .badge-ocean, .badge-lilac {
            background-color: var(--surface-lilac);
            color: var(--lilac-deep);
            border: 1px solid var(--border-pink);
        }

        [data-bs-theme="dark"] .badge-ocean,
        [data-bs-theme="dark"] .badge-lilac {
            color: #F3E8FF;
        }

        /* Hero Banner Butik Aksesoris Modern */
        .hero-boutique {
            background: linear-gradient(135deg, #FDF2F8 0%, #F3E8FF 52%, #FCE7F3 100%);
            border: 1.5px solid var(--border-pink);
            border-radius: 1.75rem !important;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .hero-boutique {
            background: linear-gradient(135deg, #2D1B4E 0%, #3B1D5E 50%, #27153D 100%);
        }

        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(45px);
            opacity: 0.45;
            pointer-events: none;
        }

        .dashed-divider {
            border-bottom: 1.5px dashed var(--border-pink);
        }

        .fav-btn {
            width: 36px;
            height: 36px;
            border-radius: 50% !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.9);
            color: var(--pink);
            border: 1.5px solid var(--border-pink);
            box-shadow: 0 4px 10px rgba(236, 72, 153, 0.15);
            transition: all 0.2s ease;
        }

        [data-bs-theme="dark"] .fav-btn {
            background-color: rgba(34, 22, 56, 0.9);
        }

        .fav-btn:hover {
            background-color: var(--pink);
            color: #ffffff !important;
            transform: scale(1.08);
        }

        .fav-btn:hover i {
            color: #ffffff !important;
        }

        .alert {
            border-radius: 1rem !important;
            border: 1.5px solid var(--border-pink) !important;
            box-shadow: var(--shadow-soft) !important;
            font-family: var(--font-sans);
        }

        .table {
            font-family: var(--font-sans);
            font-size: 0.88rem;
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink-body);
        }

        .table thead th {
            font-family: var(--font-sans);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.76rem;
            font-weight: 600;
            background-color: var(--surface-2) !important;
            color: var(--ink) !important;
            border-bottom: 1.5px solid var(--border-pink) !important;
        }

        .theme-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F472B6, #C084FC);
            display: inline-block;
        }

        /* Pagination Styling */
        .pagination .page-link {
            border-radius: 999px !important;
            margin: 0 3px;
            border: 1px solid var(--border-pink);
            color: var(--ink);
            font-weight: 500;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #F472B6, #EC4899);
            border-color: transparent;
            color: #ffffff;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $jumlahFavorit = count(session('favorit', []));
        $jumlahKeranjang = array_sum(session('keranjang', []));
    @endphp

    <nav class="navbar navbar-expand-xl sticky-top user-navbar py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none me-3" href="{{ route('user.beranda') }}">
                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                     style="width: 44px; height: 44px; background: linear-gradient(135deg, #F472B6, #C084FC); color: #fff; box-shadow: 0 4px 12px rgba(236, 72, 153, 0.25);">
                    <i class="bi bi-stars fs-5"></i>
                </div>
                <div>
                    <div class="brand-clash">Kyra <em>Charm</em></div>
                    <div class="brand-tagline d-none d-sm-block">Sentuhan Manis di Setiap Momen</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbarContent" style="border: 1.5px solid var(--border-pink); border-radius: 12px;">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="userNavbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}" href="{{ route('user.beranda') }}">
                            <i class="bi bi-house-heart me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.katalog') || request()->routeIs('user.produk.show') ? 'active' : '' }}" href="{{ route('user.katalog') }}">
                            <i class="bi bi-gem me-1"></i> Katalog Aksesoris
                        </a>
                    </li>
                    @auth
                        @if (!Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.keranjang*') ? 'active' : '' }}" href="{{ route('user.keranjang') }}">
                                    <i class="bi bi-bag-heart me-1"></i> Keranjang
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.pesanan*') ? 'active' : '' }}" href="{{ route('user.pesanan') }}">
                                    <i class="bi bi-receipt-cutoff me-1"></i> Pesanan Saya
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center flex-wrap gap-2 mt-2 mt-xl-0">
                    <form action="{{ route('user.katalog') }}" method="GET" class="d-flex" style="width: 200px;">
                        <div class="input-group input-group-sm">
                            <input
                                type="text"
                                name="q"
                                class="form-control"
                                placeholder="Cari aksesoris..."
                                value="{{ request('q') }}"
                            >
                            <button class="btn btn-sun px-3" type="submit" title="Cari Aksesoris">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    @if (!Auth::check() || !Auth::user()->isAdmin())
                        <a href="{{ route('user.favorit') }}" class="btn btn-outline-secondary btn-sm" title="Aksesoris Favorit">
                            <i class="bi bi-heart-fill" style="color: var(--pink);"></i>
                            <span>Favorit</span>
                            @if ($jumlahFavorit > 0)
                                <span class="badge" style="background: var(--pink); color: #fff;">{{ $jumlahFavorit }}</span>
                            @endif
                        </a>
                    @endif

                    @auth
                        @if (!Auth::user()->isAdmin())
                            <a href="{{ route('user.keranjang') }}" class="btn btn-outline-secondary btn-sm" title="Keranjang Belanja">
                                <i class="bi bi-bag-heart-fill" style="color: var(--lilac-deep);"></i>
                                @if ($jumlahKeranjang > 0)
                                    <span class="badge" style="background: var(--pink); color: #fff;">{{ $jumlahKeranjang }}</span>
                                @endif
                            </a>
                        @endif
                    @endauth

                    <button type="button" id="themeToggleBtn" class="btn btn-outline-secondary btn-sm" title="Ganti Mode Terang / Gelap">
                        <span class="theme-dot"></span>
                        <span id="themeText">Light</span>
                    </button>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-accent btn-sm">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-sun btn-sm">
                            Daftar
                        </a>
                    @endguest

                    @auth
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-accent btn-sm">
                                <i class="bi bi-sparkles"></i> Panel Admin
                            </a>
                        @else
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-person-circle"></i>
                                {{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <a href="{{ route('logout') }}"
                               class="btn btn-sun btn-sm"
                               onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </a>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('admin._alert')
            @yield('content')
        </div>
    </main>

    <footer class="py-4 mt-5 user-navbar" style="border-top: 1.5px solid var(--border-pink); border-bottom: none !important;">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="issue-badge"><i class="bi bi-stars"></i> Kyra Charm Boutique</span>
                <span class="fw-semibold small" style="color: var(--ink);">Kyra Charm — <em>Sentuhan Manis di Setiap Momen</em></span>
            </div>

            <ul class="nav gap-3 small">
                <li class="nav-item"><a href="{{ route('user.beranda') }}" class="nav-link p-0">Beranda</a></li>
                <li class="nav-item"><a href="{{ route('user.katalog') }}" class="nav-link p-0">Katalog</a></li>
                @if (!Auth::check() || !Auth::user()->isAdmin())
                    <li class="nav-item"><a href="{{ route('user.favorit') }}" class="nav-link p-0">Favorit</a></li>
                @endif
                @auth
                    @if (Auth::user()->isAdmin())
                        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link p-0" style="color: var(--pink) !important;">Dashboard Admin</a></li>
                    @else
                        <li class="nav-item"><a href="{{ route('user.keranjang') }}" class="nav-link p-0">Keranjang</a></li>
                    @endif
                @endauth
            </ul>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const htmlEl = document.documentElement;
            const toggleBtn = document.getElementById('themeToggleBtn');
            const themeText = document.getElementById('themeText');

            function updateToggleUI(theme) {
                if (themeText) {
                    themeText.textContent = theme === 'dark' ? 'Dark' : 'Light';
                }
            }

            updateToggleUI(htmlEl.getAttribute('data-bs-theme') || 'light');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const current = htmlEl.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                    const next = current === 'dark' ? 'light' : 'dark';
                    htmlEl.setAttribute('data-bs-theme', next);
                    localStorage.setItem('kyra_charm_theme', next);
                    updateToggleUI(next);
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
