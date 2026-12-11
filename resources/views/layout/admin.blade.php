<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Kyra Charm</title>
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
           KYRA CHARM ADMIN STUDIO — SOFT ROSE PINK & PASTEL LILAC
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
            --shadow-soft: 0 10px 26px -6px rgba(236, 72, 153, 0.11), 0 4px 12px -2px rgba(192, 132, 252, 0.08);
            --font-serif: 'Playfair Display', 'Cormorant Garamond', Georgia, serif;
            --font-sans: 'Poppins', sans-serif;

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
            --sun: #F472B6;
            --sun-hover: #EC4899;
            --sun-ink: #F472B6;
            --blue: #C084FC;
            --blue-hover: #A855F7;
            --border: #4C2E78;
        }

        body {
            background-color: var(--bg);
            color: var(--ink-body);
            font-family: var(--font-sans);
            font-size: 0.89rem;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: var(--font-serif);
            font-weight: 700;
            color: var(--ink);
        }

        h1 em, h2 em, h3 em, .brand-title em {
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
            font-size: 0.7rem;
            letter-spacing: 0.06em;
            background: var(--surface-lilac);
            color: var(--lilac-deep);
            padding: 3px 10px;
            font-weight: 600;
            border-radius: 999px;
            border: 1px solid var(--border-pink);
        }

        [data-bs-theme="dark"] .issue-badge {
            color: #F3E8FF;
        }

        .admin-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .admin-sidebar {
            width: 270px;
            background-color: var(--surface);
            border-right: 1.5px solid var(--border-pink) !important;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            transition: background-color 0.25s ease;
        }

        .brand-title {
            font-family: var(--font-serif);
            font-weight: 700;
            font-size: 1.45rem;
            line-height: 1.05;
            color: var(--ink);
        }

        .admin-sidebar .nav-link {
            font-family: var(--font-sans);
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--ink-body);
            border-radius: 999px !important;
            padding: 0.62rem 1rem;
            transition: all 0.2s ease;
        }

        .admin-sidebar .nav-link:hover {
            background-color: var(--surface-2);
            color: var(--pink);
        }

        .admin-sidebar .nav-link.active {
            background: linear-gradient(135deg, #F472B6, #EC4899);
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: 0 6px 14px rgba(236, 72, 153, 0.25);
        }

        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            background-color: var(--surface);
            border-bottom: 1.5px solid var(--border-pink) !important;
            transition: background-color 0.25s ease;
        }

        .card {
            background-color: var(--surface);
            color: var(--ink-body);
            border: 1.5px solid var(--border-pink) !important;
            border-radius: 1.25rem !important;
            box-shadow: var(--shadow-soft);
        }

        .btn {
            font-family: var(--font-sans);
            font-size: 0.83rem;
            font-weight: 600;
            border-radius: 999px !important;
            padding: 0.48rem 1.15rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-sm {
            font-size: 0.77rem;
            padding: 0.34rem 0.9rem;
        }

        .btn-sun {
            background: linear-gradient(135deg, #F472B6 0%, #EC4899 100%);
            color: #ffffff !important;
            border: none !important;
            box-shadow: 0 5px 14px rgba(236, 72, 153, 0.24);
        }

        .btn-sun:hover {
            background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%);
            color: #ffffff !important;
        }

        .btn-accent {
            background: linear-gradient(135deg, #C084FC 0%, #9333EA 100%);
            color: #ffffff !important;
            border: none !important;
        }

        .btn-accent:hover {
            background: linear-gradient(135deg, #A855F7 0%, #7E22CE 100%);
            color: #ffffff !important;
        }

        .btn-outline-accent, .btn-outline-secondary, .btn-outline-primary {
            background-color: var(--surface-2);
            color: var(--ink) !important;
            border: 1.5px solid var(--border-pink) !important;
        }

        .btn-outline-accent:hover, .btn-outline-secondary:hover, .btn-outline-primary:hover {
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
        }

        .form-control, .form-select, .input-group-text {
            font-family: var(--font-sans);
            font-size: 0.85rem;
            background-color: var(--surface);
            color: var(--ink-body);
            border: 1.5px solid var(--border-pink) !important;
            border-radius: 0.9rem !important;
        }

        .badge {
            font-family: var(--font-sans);
            border-radius: 999px !important;
            font-weight: 600;
            padding: 0.42em 0.85em;
        }

        .table {
            font-family: var(--font-sans);
            font-size: 0.86rem;
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink-body);
        }

        .table thead th {
            font-family: var(--font-sans);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-size: 0.75rem;
            font-weight: 600;
            background-color: var(--surface-2) !important;
            color: var(--ink) !important;
            border-bottom: 1.5px solid var(--border-pink) !important;
        }

        .table-thumb {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 0.85rem !important;
            border: 1.5px solid var(--border-pink);
        }

        .theme-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: linear-gradient(135deg, #F472B6, #C084FC);
            display: inline-block;
        }

        .dropdown-menu {
            border-radius: 1rem !important;
            border: 1.5px solid var(--border-pink) !important;
            box-shadow: var(--shadow-soft) !important;
            background-color: var(--surface);
            font-family: var(--font-sans);
            font-size: 0.85rem;
        }

        @media (max-width: 991.98px) {
            .admin-wrapper {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none !important;
                border-bottom: 1.5px solid var(--border-pink) !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        @include('layout.sidebar-admin')

        <div class="admin-main">
            <header class="admin-topbar px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="issue-badge mb-1"><i class="bi bi-sparkles"></i> Kyra Charm Boutique Studio</span>
                    <h1 class="h4 fw-bold mb-0">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="text-secondary small mb-0 mt-1">@yield('subtitle')</p>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="themeToggleBtn" class="btn btn-outline-secondary btn-sm px-3 py-2" title="Ganti Tema Light / Dark">
                        <span class="theme-dot"></span>
                        <span id="themeText" class="small fw-semibold">Light Mode</span>
                    </button>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-sun btn-sm dropdown-toggle px-3 py-2" type="button" id="profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span class="navbar-profile-name d-none d-md-inline fw-semibold">{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                                <li class="dropdown-header fw-semibold">Halo, {{ Auth::user()->name }}</li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i> Profil Saya
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('user.beranda') }}">
                                        <i class="bi bi-shop-window me-2"></i> Lihat Butik Kyra Charm
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <a class="dropdown-item text-danger fw-semibold" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); this.closest('form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @include('admin._alert')
                @yield('content')
            </main>

            <footer class="px-4 py-3 text-center text-secondary small" style="border-top: 1.5px solid var(--border-pink); background: var(--surface);">
                <strong>Kyra Charm</strong> — <em>Sentuhan Manis di Setiap Momen</em> &bull; E-Commerce Aksesoris Wanita (Laravel 12)
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const htmlEl = document.documentElement;
            const toggleBtn = document.getElementById('themeToggleBtn');
            const themeText = document.getElementById('themeText');

            function updateToggleUI(theme) {
                if (themeText) {
                    themeText.textContent = theme === 'dark' ? 'Dark Mode' : 'Light Mode';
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
