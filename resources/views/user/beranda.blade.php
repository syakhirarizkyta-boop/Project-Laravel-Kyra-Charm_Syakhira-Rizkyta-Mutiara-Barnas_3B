@extends('layout.user')

@section('title', 'Beranda — Sentuhan Manis di Setiap Momen')

@section('content')
    @php
        $favoritIds = session('favorit', []);
        $isAdmin = Auth::check() && Auth::user()->isAdmin();
    @endphp

    <!-- Hero Section Butik Aksesoris Modern (Gradien Lembut Pink-Lilac) -->
    <section class="hero-boutique p-4 p-lg-5 mb-5">
        <div class="hero-orb" style="width: 240px; height: 240px; background: #F472B6; top: -60px; right: -40px;"></div>
        <div class="hero-orb" style="width: 220px; height: 220px; background: #C084FC; bottom: -50px; left: 20%;"></div>

        <div class="row align-items-center g-4 position-relative">
            <div class="col-12 col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 mb-3">
                    <span class="issue-badge">
                        <i class="bi bi-sparkles"></i> Koleksi Eksklusif Coquette &amp; Pastel
                    </span>
                    <span class="badge" style="background: rgba(236, 72, 153, 0.12); color: var(--pink);">
                        Handmade with Love
                    </span>
                </div>

                <h1 class="display-5 fw-bold mb-3" style="line-height: 1.15;">
                    Sentuhan <em>Manis</em> di Setiap Momen Spesialmu
                </h1>

                <p class="mb-4" style="font-size: 0.96rem; line-height: 1.75; max-width: 560px; color: var(--ink-body);">
                    Selamat datang di <strong>Kyra Charm</strong> — butik aksesoris wanita pilihan dengan koleksi gelang mutiara pastel, kalung lilac, anting bunga, hingga bag charm estetik untuk melengkapi gaya harianmu.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <a href="{{ route('user.katalog') }}" class="btn btn-sun btn-lg px-4">
                        <i class="bi bi-gem"></i> Jelajahi Koleksi
                    </a>
                    @if ($isAdmin)
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-accent btn-lg px-4">
                            <i class="bi bi-grid-1x2-fill"></i> Kembali ke Panel Admin
                        </a>
                    @else
                        <a href="{{ route('user.favorit') }}" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="bi bi-heart-fill" style="color: var(--pink);"></i> Wishlist ({{ count($favoritIds) }})
                        </a>
                    @endif
                </div>

                <!-- Highlight Keunggulan Butik -->
                <div class="row g-2 pt-2">
                    <div class="col-12 col-sm-4">
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-pill" style="background: var(--surface); border: 1px solid var(--border-pink);">
                            <i class="bi bi-stars" style="color: var(--pink);"></i>
                            <span class="small fw-semibold" style="color: var(--ink);">Desain Girly &amp; Unik</span>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-pill" style="background: var(--surface); border: 1px solid var(--border-pink);">
                            <i class="bi bi-shield-heart" style="color: var(--lilac-deep);"></i>
                            <span class="small fw-semibold" style="color: var(--ink);">Hypoallergenic</span>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-pill" style="background: var(--surface); border: 1px solid var(--border-pink);">
                            <i class="bi bi-whatsapp text-success"></i>
                            <span class="small fw-semibold" style="color: var(--ink);">Order Cepat via WA</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                @if ($produkUnggulan)
                    <div class="card p-3 mx-auto" style="max-width: 340px;">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 dashed-divider">
                            <span class="mono-tag"><i class="bi bi-heart-fill me-1"></i> Pilihan Butik</span>
                            <span class="issue-badge">{{ $produkUnggulan->kategori->nama_kategori ?? 'Aksesoris' }}</span>
                        </div>
                        <div class="position-relative mb-3">
                            <img
                                src="{{ $produkUnggulan->gambar_url }}"
                                alt="{{ $produkUnggulan->nama }}"
                                class="img-fluid object-fit-cover w-100 rounded-4"
                                style="aspect-ratio: 1/1; border: 1.5px solid var(--border-pink);"
                            >
                        </div>
                        <h3 class="h6 fw-bold mb-1 product-title-clamp">{{ $produkUnggulan->nama }}</h3>
                        <div class="price-text fs-5 mb-3">
                            Rp {{ number_format($produkUnggulan->harga, 0, ',', '.') }}
                        </div>
                        <a href="{{ route('user.produk.show', $produkUnggulan) }}" class="btn btn-sm btn-sun w-100">
                            Lihat Detail Aksesoris <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- 3 Kartu Pintasan Kategori Aksesoris -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3 pb-2 dashed-divider">
            <div>
                <span class="mono-tag d-block">Koleksi Pilihan</span>
                <h2 class="h3 fw-bold mb-0">Kategori <em>Aksesoris</em></h2>
            </div>
            <span class="issue-badge">{{ $kategori->count() }} Kategori</span>
        </div>

        <div class="row g-3">
            @foreach ($kategori as $kat)
                @php
                    $icons = ['bi-gem', 'bi-stars', 'bi-heart-fill'];
                    $icon = $icons[$loop->index % count($icons)];
                @endphp
                <div class="col-12 col-md-4">
                    <a href="{{ route('user.katalog', ['kategori' => $kat->id]) }}" class="text-decoration-none">
                        <div class="card product-card p-3 h-100">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center fs-4 flex-shrink-0 rounded-circle"
                                     style="width: 54px; height: 54px; color: #ffffff; background: linear-gradient(135deg, #F472B6, #C084FC); box-shadow: 0 4px 12px rgba(236, 72, 153, 0.25);">
                                    <i class="bi {{ $icon }}"></i>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <h3 class="h5 fw-bold mb-1 text-truncate">{{ $kat->nama_kategori }}</h3>
                                    <span class="small text-secondary">{{ $kat->produk_count }} Koleksi Cantik</span>
                                </div>
                                <span class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 36px; height: 36px; padding: 0;">
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Koleksi Aksesoris Terbaru -->
    <section>
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 pb-2 dashed-divider gap-2">
            <div>
                <span class="mono-tag d-block">Kyra Charm Boutique</span>
                <h2 class="h3 fw-bold mb-0">Aksesoris <em>Terbaru</em></h2>
            </div>
            <a href="{{ route('user.katalog') }}" class="btn btn-outline-accent btn-sm">
                Lihat Semua Katalog <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($produkTerbaru as $item)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card product-card h-100 d-flex flex-column">
                        <div class="position-relative p-3 pb-0">
                            <a href="{{ route('user.produk.show', $item) }}">
                                <img
                                    src="{{ $item->gambar_url }}"
                                    alt="{{ $item->nama }}"
                                    class="card-img-top object-fit-cover rounded-4"
                                    style="aspect-ratio: 1/1; border: 1.5px solid var(--border-pink);"
                                >
                            </a>
                            <span class="badge badge-ocean position-absolute" style="top: 24px; left: 24px;">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </span>
                            @if (!$isAdmin)
                                <form action="{{ route('user.favorit.toggle', $item) }}" method="POST" class="position-absolute" style="top: 24px; right: 24px;">
                                    @csrf
                                    <button type="submit" class="fav-btn" title="Simpan ke Favorit">
                                        @if (in_array($item->id, $favoritIds))
                                            <i class="bi bi-heart-fill" style="color: var(--pink);"></i>
                                        @else
                                            <i class="bi bi-heart"></i>
                                        @endif
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="mono-tag">Kyra #{{ str_pad((string)$item->id, 2, '0', STR_PAD_LEFT) }}</span>
                                @if ($item->stok > 0)
                                    <span class="badge" style="background: #FDF2F8; color: #DB2777; border: 1px solid #FBCFE8;">
                                        Stok: {{ $item->stok }}
                                    </span>
                                @else
                                    <span class="badge text-bg-danger">Habis</span>
                                @endif
                            </div>

                            <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none">
                                <h3 class="h6 fw-bold mb-2 product-title-clamp">{{ $item->nama }}</h3>
                            </a>
                            <div class="fs-5 price-text mb-3">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <div class="mt-auto">
                                @if ($isAdmin)
                                    <a href="{{ route('user.produk.show', $item) }}" class="btn btn-outline-accent w-100">
                                        <i class="bi bi-eye"></i> Lihat Detail
                                    </a>
                                @else
                                    <form action="{{ route('user.keranjang.tambah', $item) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sun w-100" {{ $item->stok == 0 ? 'disabled' : '' }}>
                                            @if ($item->stok > 0)
                                                <i class="bi bi-bag-plus-fill"></i> + Keranjang
                                            @else
                                                Stok Habis
                                            @endif
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card p-5 text-center text-secondary">
                        Belum ada aksesoris yang tersedia saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </section>
@endsection
