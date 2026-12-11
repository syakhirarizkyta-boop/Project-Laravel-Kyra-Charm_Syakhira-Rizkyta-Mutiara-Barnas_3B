<aside class="admin-sidebar d-flex flex-column flex-shrink-0 p-3">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-3 text-decoration-none brand-header pb-3" style="border-bottom: 1.5px dashed var(--border-pink);">
        <div class="d-flex align-items-center justify-content-center rounded-circle me-2 flex-shrink-0"
             style="width: 44px; height: 44px; background: linear-gradient(135deg, #F472B6, #C084FC); color: #fff; box-shadow: 0 4px 12px rgba(236, 72, 153, 0.25);">
            <i class="bi bi-stars fs-5"></i>
        </div>
        <div>
            <span class="issue-badge mb-1">Admin Boutique</span>
            <div class="brand-title">Kyra <em>Charm</em></div>
        </div>
    </a>

    @auth
        <div class="p-2 px-3 mb-3 d-flex align-items-center gap-2 rounded-4" style="background: var(--surface-2); border: 1.5px solid var(--border-pink);">
            <div class="fw-bold d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle"
                 style="width: 38px; height: 38px; background: linear-gradient(135deg, #F472B6, #EC4899); color: #ffffff;">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            <div class="sidebar-profile-info overflow-hidden">
                <div class="sidebar-profile-name fw-semibold small text-truncate">{{ Auth::user()->name }}</div>
                <div class="sidebar-profile-email text-secondary text-truncate" style="font-size: 0.74rem;">{{ Auth::user()->email }}</div>
            </div>
        </div>
    @endauth

    <div class="text-uppercase fw-semibold px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em; color: var(--pink);">
        Menu Manajemen
    </div>

    <ul class="nav nav-pills flex-column mb-auto gap-2">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.produk.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                <i class="bi bi-gem"></i>
                <span>Data Aksesoris</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.kategori.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i>
                <span>Kategori Aksesoris</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.penjualan.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check-fill"></i>
                <span>Data Penjualan</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.users.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Data Pelanggan</span>
            </a>
        </li>
    </ul>

    <div class="mt-auto pt-3 d-flex flex-column gap-2" style="border-top: 1.5px dashed var(--border-pink);">
        <a href="{{ route('user.beranda') }}" class="btn btn-outline-accent w-100">
            <i class="bi bi-shop-window"></i>
            <span>Lihat Butik (Pembeli)</span>
        </a>
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <a href="{{ route('logout') }}"
                   class="btn btn-outline-danger btn-sm w-100"
                   onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar Akun</span>
                </a>
            </form>
        @endauth
    </div>
</aside>
