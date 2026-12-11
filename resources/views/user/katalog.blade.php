@extends('layout.user')

@section('title', 'Katalog Aksesoris')

@section('content')
    @php
        $favoritIds = session('favorit', []);
        $currentSort = request('sort', request('urut', 'terbaru'));
        $isAdmin = Auth::check() && Auth::user()->isAdmin();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 pb-3 dashed-divider gap-3">
        <div>
            <span class="mono-tag d-block"><i class="bi bi-sparkles me-1"></i> Koleksi Butik Kyra Charm</span>
            <h1 class="h2 fw-bold mb-0">Katalog <em>Aksesoris</em></h1>
        </div>

        <!-- Filter Pill Kategori -->
        <div class="d-flex flex-wrap gap-2">
            <a
                href="{{ route('user.katalog', array_filter(['q' => request('q'), 'min_harga' => request('min_harga'), 'max_harga' => request('max_harga'), 'sort' => request('sort')])) }}"
                class="btn btn-sm px-3 {{ !request('kategori') ? 'btn-sun' : 'btn-outline-secondary' }}"
            >
                Semua Koleksi
            </a>
            @foreach ($kategori as $kat)
                <a
                    href="{{ route('user.katalog', array_filter(['kategori' => $kat->id, 'q' => request('q'), 'min_harga' => request('min_harga'), 'max_harga' => request('max_harga'), 'sort' => request('sort')])) }}"
                    class="btn btn-sm px-3 {{ request('kategori') == $kat->id ? 'btn-sun' : 'btn-outline-secondary' }}"
                >
                    {{ $kat->nama_kategori }} ({{ $kat->produk_count }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- Fitur Novelty 1: Filter Pencarian, Rentang Harga (Min - Max) & Pengurutan Produk -->
    <div class="card p-3 p-md-4 mb-4">
        <form action="{{ route('user.katalog') }}" method="GET" class="row g-3 align-items-end">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif

            <div class="col-12 col-lg-4">
                <label class="form-label small fw-semibold mb-1" style="color: var(--ink);">
                    <i class="bi bi-search me-1" style="color: var(--pink);"></i> Cari Aksesoris
                </label>
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Gelang mutiara, kalung lilac, cincin..."
                    value="{{ request('q') }}"
                >
            </div>

            <div class="col-6 col-sm-4 col-lg-2">
                <label class="form-label small fw-semibold mb-1" style="color: var(--ink);">
                    Harga Minimum (Rp)
                </label>
                <input
                    type="number"
                    name="min_harga"
                    class="form-control"
                    placeholder="25000"
                    min="0"
                    step="1000"
                    value="{{ request('min_harga') }}"
                >
            </div>

            <div class="col-6 col-sm-4 col-lg-2">
                <label class="form-label small fw-semibold mb-1" style="color: var(--ink);">
                    Harga Maksimum (Rp)
                </label>
                <input
                    type="number"
                    name="max_harga"
                    class="form-control"
                    placeholder="120000"
                    min="0"
                    step="1000"
                    value="{{ request('max_harga') }}"
                >
            </div>

            <div class="col-12 col-sm-4 col-lg-2">
                <label class="form-label small fw-semibold mb-1" style="color: var(--ink);">
                    Urutkan
                </label>
                <select name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="terbaru" {{ $currentSort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="termurah" {{ in_array($currentSort, ['termurah', 'harga_asc']) ? 'selected' : '' }}>Harga Termurah</option>
                    <option value="termahal" {{ in_array($currentSort, ['termahal', 'harga_desc']) ? 'selected' : '' }}>Harga Termahal</option>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-sun flex-grow-1">
                    <i class="bi bi-funnel-fill"></i> Terapkan
                </button>
                @if (request('q') || request('kategori') || request('min_harga') || request('max_harga') || request('sort') || request('urut'))
                    <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary px-3" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>

        @if (request('min_harga') || request('max_harga') || request('q'))
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 dashed-divider small">
                <span class="text-secondary">Filter aktif:</span>
                @if (request('q'))
                    <span class="issue-badge">Kata kunci: "{{ request('q') }}"</span>
                @endif
                @if (request('min_harga'))
                    <span class="issue-badge">Min: Rp {{ number_format((int) request('min_harga'), 0, ',', '.') }}</span>
                @endif
                @if (request('max_harga'))
                    <span class="issue-badge">Maks: Rp {{ number_format((int) request('max_harga'), 0, ',', '.') }}</span>
                @endif
            </div>
        @endif
    </div>

    <!-- Grid 4 Kolom Kartu Produk -->
    <div class="row g-4">
        @forelse ($produk as $item)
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
                            <h2 class="h6 fw-bold mb-1 product-title-clamp">{{ $item->nama }}</h2>
                        </a>
                        <p class="text-secondary small text-truncate mb-2">{{ $item->deskripsi }}</p>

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
                <div class="card p-5 text-center">
                    <i class="bi bi-gem fs-1 mb-2" style="color: var(--pink);"></i>
                    <h3 class="h4 fw-bold">Aksesoris Tidak <em>Ditemukan</em></h3>
                    <p class="text-secondary mb-3">Coba sesuaikan rentang harga, kata kunci pencarian, atau pilih kategori lainnya.</p>
                    <div>
                        <a href="{{ route('user.katalog') }}" class="btn btn-sun">Reset Filter Katalog</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($produk->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $produk->links() }}
        </div>
    @endif
@endsection
