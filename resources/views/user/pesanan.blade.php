@extends('layout.user')

@section('title', 'Riwayat Pesanan Saya')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <span class="mono-tag d-block">Kyra Charm Boutique</span>
            <h1 class="h3 fw-bold mb-1">Riwayat <em>Pesanan</em> Saya</h1>
            <p class="text-secondary small mb-0">Daftar transaksi pembelian aksesoris yang telah berhasil kamu checkout</p>
        </div>
        <a href="{{ route('user.katalog') }}" class="btn btn-sun btn-sm">
            <i class="bi bi-bag-plus-fill me-1"></i> Belanja Lagi
        </a>
    </div>

    {{-- Fitur Novelty 2: Kartu & Modal Konfirmasi Sukses Checkout Langsung ke WhatsApp --}}
    @if (session('checkout_wa'))
        @php
            $waData = session('checkout_wa');
        @endphp
        <div class="card p-4 mb-4" style="background: linear-gradient(135deg, #FDF2F8 0%, #F3E8FF 100%); border: 2px solid #F472B6 !important;">
            <div class="row align-items-center g-3">
                <div class="col-12 col-lg-8">
                    <span class="issue-badge mb-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Checkout Berhasil Disimpan
                    </span>
                    <h2 class="h4 fw-bold mb-1">Terima Kasih, <em>{{ $waData['nama_pembeli'] }}</em>!</h2>
                    <p class="mb-2 small">
                        Pesananmu dengan kode <strong>{{ $waData['kode_transaksi'] }}</strong> senilai
                        <strong class="price-text">Rp {{ number_format($waData['total_harga'], 0, ',', '.') }}</strong>
                        telah tercatat di sistem dan stok aksesoris sudah diperbarui.
                    </p>
                    <p class="mb-0 small text-secondary">
                        Klik tombol di samping untuk mengirimkan rincian pesanan otomatis ke WhatsApp Admin Kyra Charm (<strong>0858-6104-0874</strong>).
                    </p>
                </div>
                <div class="col-12 col-lg-4 text-lg-end">
                    <a href="{{ $waData['wa_url'] }}" target="_blank" rel="noopener" class="btn btn-lg w-100 text-white shadow-sm"
                       style="background: linear-gradient(135deg, #22C55E, #16A34A); border: none;">
                        <i class="bi bi-whatsapp fs-5"></i> Konfirmasi Pesanan via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Modal Pop-Up Konfirmasi Checkout WhatsApp -->
        <div class="modal fade" id="checkoutWaModal" tabindex="-1" aria-labelledby="checkoutWaModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content card p-3" style="border-radius: 1.5rem !important;">
                    <div class="modal-header border-0 pb-1">
                        <span class="issue-badge"><i class="bi bi-sparkles"></i> Kyra Charm Order</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-center pt-2">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                             style="width: 68px; height: 68px; background: linear-gradient(135deg, #F472B6, #C084FC); color: #fff;">
                            <i class="bi bi-bag-heart-fill fs-2"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-1">Pesanan Berhasil Dibuat!</h3>
                        <p class="text-secondary small mb-3">Kode Transaksi: <strong>{{ $waData['kode_transaksi'] }}</strong></p>

                        <div class="text-start p-3 rounded-4 mb-3 small" style="background: var(--surface-2); border: 1px solid var(--border-pink);">
                            <div class="fw-semibold mb-2" style="color: var(--ink);">Rincian Aksesoris:</div>
                            @foreach ($waData['items'] as $idx => $itemWa)
                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ $idx + 1 }}. {{ $itemWa['nama'] }} ({{ $itemWa['qty'] }}x)</span>
                                    <span class="fw-semibold">Rp {{ number_format($itemWa['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <hr class="my-2" style="border-color: var(--border-pink);">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Total Pembayaran</span>
                                <span class="price-text">Rp {{ number_format($waData['total_harga'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <a href="{{ $waData['wa_url'] }}" target="_blank" rel="noopener" class="btn btn-lg w-100 text-white mb-2"
                           style="background: linear-gradient(135deg, #22C55E, #16A34A); border: none;">
                            <i class="bi bi-whatsapp"></i> Konfirmasi Pesanan via WhatsApp
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-bs-dismiss="modal">
                            Lihat Riwayat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const modalEl = document.getElementById('checkoutWaModal');
                    if (modalEl && typeof bootstrap !== 'undefined') {
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                    }
                });
            </script>
        @endpush
    @endif

    @forelse ($pesanan as $trx)
        @php
            $barisItemWa = [];
            foreach ($trx->details as $idx => $det) {
                $namaItem = $det->produk->nama ?? 'Aksesoris Kyra Charm';
                $barisItemWa[] = ($idx + 1) . '. ' . $namaItem . ' (' . $det->jumlah . ' pcs) - Rp ' . number_format($det->subtotal, 0, ',', '.');
            }
            $teksWaTrx = "Halo Admin *Kyra Charm* 🌸,\n"
                . "Saya ingin mengonfirmasi pesanan aksesoris saya:\n\n"
                . "*Kode Transaksi:* " . $trx->kode_transaksi . "\n"
                . "*Nama Pembeli:* " . (Auth::user()->name ?? 'Pelanggan Kyra') . "\n\n"
                . "*Daftar Aksesoris:*\n"
                . implode("\n", $barisItemWa) . "\n\n"
                . "*Total Pembayaran:* Rp " . number_format($trx->total_harga, 0, ',', '.') . "\n\n"
                . "Terima kasih! ✨";
            $linkWaTrx = 'https://wa.me/6285861040874?text=' . rawurlencode($teksWaTrx);
        @endphp

        <div class="card p-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center pb-3 mb-3 dashed-divider gap-2">
                <div>
                    <span class="fw-bold me-2" style="color: var(--pink);">{{ $trx->kode_transaksi }}</span>
                    <span class="text-secondary small">
                        <i class="bi bi-calendar3 me-1"></i>{{ $trx->created_at?->format('d M Y, H:i') }} WIB
                    </span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge rounded-pill text-bg-success px-3 py-2">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ $trx->status }}
                    </span>
                    <a href="{{ $linkWaTrx }}" target="_blank" rel="noopener" class="btn btn-sm text-white"
                       style="background: linear-gradient(135deg, #22C55E, #16A34A); border: none;">
                        <i class="bi bi-whatsapp"></i> Konfirmasi Pesanan via WhatsApp
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0">
                    <tbody>
                        @foreach ($trx->details as $detail)
                            <tr>
                                <td style="width: 68px;">
                                    @if ($detail->produk)
                                        <img src="{{ $detail->produk->gambar_url }}" alt="{{ $detail->produk->nama }}" class="rounded-4 object-fit-cover" style="width: 54px; height: 54px; border: 1.5px solid var(--border-pink);">
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold" style="color: var(--ink);">{{ $detail->produk->nama ?? 'Aksesoris' }}</div>
                                    <small class="text-secondary">{{ $detail->jumlah }} pcs x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 mt-2 dashed-divider gap-2">
                <span class="text-secondary small">Total Item: {{ $trx->details->sum('jumlah') }} pcs</span>
                <div>
                    <span class="text-secondary small me-2">Total Pembayaran:</span>
                    <span class="fs-5 fw-bold price-text">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="card p-5 text-center">
            <i class="bi bi-receipt fs-1 mb-3" style="color: var(--pink);"></i>
            <h2 class="h5 fw-bold">Belum Ada Riwayat Transaksi</h2>
            <p class="text-secondary mb-4">Kamu belum melakukan checkout pesanan. Yuk pilih aksesoris favoritmu di katalog Kyra Charm!</p>
            <div>
                <a href="{{ route('user.katalog') }}" class="btn btn-sun px-4">
                    Mulai Belanja Sekarang
                </a>
            </div>
        </div>
    @endforelse
@endsection
