@extends('layout.user')

@section('title', $produk->nama)

@section('content')
    @php
        $favoritIds = session('favorit', []);
        $isFavorit = in_array($produk->id, $favoritIds);
        $isAdmin = Auth::check() && Auth::user()->isAdmin();
    @endphp

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}" class="text-decoration-none" style="color: var(--pink);">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.katalog') }}" class="text-decoration-none" style="color: var(--pink);">Katalog</a></li>
            @if ($produk->kategori)
                <li class="breadcrumb-item">
                    <a href="{{ route('user.katalog', ['kategori' => $produk->kategori_produk_id]) }}" class="text-decoration-none" style="color: var(--pink);">
                        {{ $produk->kategori->nama_kategori }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama }}</li>
        </ol>
    </nav>

    <!-- Detail Produk Utama -->
    <div class="card p-4 mb-5">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-5">
                <img
                    src="{{ $produk->gambar_url }}"
                    alt="{{ $produk->nama }}"
                    class="img-fluid rounded-4 w-100 object-fit-cover"
                    style="aspect-ratio: 1/1; border: 1.5px solid var(--border-pink);"
                >
            </div>

            <div class="col-12 col-md-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge badge-ocean px-3 py-2">
                        <i class="bi bi-tag-fill me-1"></i> {{ $produk->kategori->nama_kategori ?? '-' }}
                    </span>
                    @if ($produk->stok > 0)
                        <span class="badge text-bg-success px-3 py-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Stok Tersedia: {{ $produk->stok }} pcs
                        </span>
                    @else
                        <span class="badge text-bg-danger px-3 py-2">
                            <i class="bi bi-x-circle-fill me-1"></i> Stok Habis
                        </span>
                    @endif
                </div>

                <h1 class="h2 fw-bold mb-2">{{ $produk->nama }}</h1>
                <div class="display-6 fw-bold price-text mb-4">
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </div>

                <div class="mb-4">
                    <h2 class="h6 fw-bold text-uppercase text-secondary">Deskripsi Aksesoris</h2>
                    <p class="mb-0" style="line-height: 1.75;">{{ $produk->deskripsi }}</p>
                </div>

                <hr class="my-4" style="border-color: var(--border-pink);">

                @if ($isAdmin)
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-sun">
                            <i class="bi bi-pencil-square me-1"></i> Edit Produk di Panel Admin
                        </a>
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-accent">
                            <i class="bi bi-grid-1x2-fill me-1"></i> Kelola Data Aksesoris
                        </a>
                    </div>
                @else
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-sm-8">
                            <form action="{{ route('user.keranjang.tambah', $produk) }}" method="POST" class="row g-2 align-items-end">
                                @csrf
                                <div class="col-4">
                                    <label for="qty" class="form-label small fw-semibold mb-1">Jumlah</label>
                                    <input
                                        type="number"
                                        name="qty"
                                        id="qty"
                                        class="form-control text-center"
                                        value="1"
                                        min="1"
                                        max="{{ max(1, $produk->stok) }}"
                                        {{ $produk->stok == 0 ? 'disabled' : '' }}
                                    >
                                </div>
                                <div class="col-8">
                                    <button type="submit" class="btn btn-sun w-100 py-2" {{ $produk->stok == 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-bag-plus-fill me-1"></i> + Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="col-12 col-sm-4">
                            <form action="{{ route('user.favorit.toggle', $produk) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-accent w-100 py-2">
                                    @if ($isFavorit)
                                        <i class="bi bi-heart-fill text-danger me-1"></i> Tersimpan
                                    @else
                                        <i class="bi bi-heart me-1"></i> Wishlist
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Produk Serupa -->
    @if ($produkSerupa->isNotEmpty())
        <div>
            <h2 class="h4 fw-bold mb-3">Koleksi Serupa di <em>{{ $produk->kategori->nama_kategori ?? 'Kategori Ini' }}</em></h2>
            <div class="row g-4">
                @foreach ($produkSerupa as $item)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card product-card h-100 d-flex flex-column">
                            <div class="p-3 pb-0">
                                <a href="{{ route('user.produk.show', $item) }}">
                                    <img
                                        src="{{ $item->gambar_url }}"
                                        alt="{{ $item->nama }}"
                                        class="card-img-top rounded-4 object-fit-cover"
                                        style="aspect-ratio: 1/1; border: 1.5px solid var(--border-pink);"
                                    >
                                </a>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none">
                                    <h3 class="h6 fw-bold mb-1 product-title-clamp">{{ $item->nama }}</h3>
                                </a>
                                <div class="price-text mb-3">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </div>
                                <div class="mt-auto">
                                    <a href="{{ route('user.produk.show', $item) }}" class="btn btn-sm btn-outline-accent w-100">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
