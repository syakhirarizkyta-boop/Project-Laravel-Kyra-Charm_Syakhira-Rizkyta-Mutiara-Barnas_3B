@extends('layout.user')

@section('title', 'Aksesoris Favorit Saya')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="mono-tag d-block">Wishlist Pilihanmu</span>
            <h1 class="h3 fw-bold mb-1">Aksesoris <em>Favorit</em> Saya</h1>
            <p class="text-secondary small mb-0">Daftar aksesoris impian yang kamu simpan di Kyra Charm</p>
        </div>
        <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-gem me-1"></i> Lihat Katalog
        </a>
    </div>

    <div class="row g-4">
        @forelse ($produkFavorit as $item)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card product-card h-100 d-flex flex-column">
                    <div class="position-relative p-3 pb-0">
                        <a href="{{ route('user.produk.show', $item) }}">
                            <img
                                src="{{ $item->gambar_url }}"
                                alt="{{ $item->nama }}"
                                class="card-img-top rounded-4 object-fit-cover"
                                style="aspect-ratio: 1/1; border: 1.5px solid var(--border-pink);"
                            >
                        </a>
                        <span class="badge badge-ocean position-absolute" style="top: 24px; left: 24px;">
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <a href="{{ route('user.produk.show', $item) }}" class="text-decoration-none">
                            <h2 class="h6 fw-bold mb-1 product-title-clamp">{{ $item->nama }}</h2>
                        </a>
                        <div class="fs-5 price-text mb-2">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </div>

                        <div class="small mb-3">
                            @if ($item->stok > 0)
                                <span class="badge text-bg-success">Tersedia ({{ $item->stok }} pcs)</span>
                            @else
                                <span class="badge text-bg-danger">Stok Habis</span>
                            @endif
                        </div>

                        <div class="mt-auto d-flex flex-column gap-2">
                            <form action="{{ route('user.keranjang.tambah', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sun btn-sm w-100" {{ $item->stok == 0 ? 'disabled' : '' }}>
                                    <i class="bi bi-bag-plus-fill me-1"></i> + Pindah ke Keranjang
                                </button>
                            </form>

                            <form action="{{ route('user.favorit.toggle', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                    <i class="bi bi-trash me-1"></i> Hapus dari Favorit
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card p-5 text-center">
                    <i class="bi bi-heart fs-1 mb-3" style="color: var(--pink);"></i>
                    <h2 class="h5 fw-bold">Belum Ada Aksesoris Favorit</h2>
                    <p class="text-secondary mb-4">Klik ikon hati pada aksesoris di katalog Kyra Charm untuk menyimpannya ke halaman ini.</p>
                    <div>
                        <a href="{{ route('user.katalog') }}" class="btn btn-sun px-4">
                            Jelajahi Katalog Kyra Charm
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
