<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $items = [];
        $totalHarga = 0;

        if (!empty($keranjang)) {
            $produkList = Produk::with('kategori')->whereIn('id', array_keys($keranjang))->get()->keyBy('id');

            foreach ($keranjang as $produkId => $qty) {
                if (isset($produkList[$produkId])) {
                    $produk = $produkList[$produkId];
                    $subtotal = $produk->harga * $qty;
                    $totalHarga += $subtotal;

                    $items[] = [
                        'produk' => $produk,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }
            }
        }

        return view('user.keranjang', compact('items', 'totalHarga'));
    }

    public function tambah(Request $request, Produk $produk)
    {
        if ($produk->stok <= 0) {
            return back()->with('error', 'Maaf, stok aksesoris "' . $produk->nama . '" sedang habis.');
        }

        $qtyInput = max(1, (int) $request->input('qty', 1));
        $keranjang = session('keranjang', []);
        $qtySaatIni = $keranjang[$produk->id] ?? 0;
        $qtyBaru = min($produk->stok, $qtySaatIni + $qtyInput);

        $keranjang[$produk->id] = $qtyBaru;
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Aksesoris "' . $produk->nama . '" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Produk $produk)
    {
        $qty = (int) $request->input('qty', 1);
        $keranjang = session('keranjang', []);

        if ($qty <= 0) {
            unset($keranjang[$produk->id]);
            session(['keranjang' => $keranjang]);

            return redirect()->route('user.keranjang')->with('success', 'Aksesoris dihapus dari keranjang.');
        }

        if ($qty > $produk->stok) {
            return redirect()->route('user.keranjang')
                ->with('error', 'Jumlah melebihi sisa stok "' . $produk->nama . '" (' . $produk->stok . ' pcs).');
        }

        $keranjang[$produk->id] = $qty;
        session(['keranjang' => $keranjang]);

        return redirect()->route('user.keranjang')->with('success', 'Jumlah pembelian berhasil diperbarui.');
    }

    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('user.keranjang')->with('success', 'Aksesoris "' . $produk->nama . '" dihapus dari keranjang.');
    }

    public function checkout()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.keranjang')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $produkIds = array_keys($keranjang);

        $hasilCheckout = DB::transaction(function () use ($keranjang, $produkIds) {
            $produkList = Produk::whereIn('id', $produkIds)->lockForUpdate()->get()->keyBy('id');
            $totalHarga = 0;

            foreach ($keranjang as $produkId => $qty) {
                if (!isset($produkList[$produkId])) {
                    return ['error' => 'Salah satu aksesoris tidak ditemukan.'];
                }

                $produk = $produkList[$produkId];
                if ($produk->stok < $qty) {
                    return ['error' => 'Stok aksesoris "' . $produk->nama . '" tidak mencukupi (tersisa ' . $produk->stok . ' pcs).'];
                }

                $totalHarga += $produk->harga * $qty;
            }

            // Buat kode transaksi unik
            $urutan = Penjualan::whereDate('created_at', today())->count() + 1;
            $kodeTransaksi = 'TRX-' . now()->format('Ymd') . '-' . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
            while (Penjualan::where('kode_transaksi', $kodeTransaksi)->exists()) {
                $urutan++;
                $kodeTransaksi = 'TRX-' . now()->format('Ymd') . '-' . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
            }

            // Simpan data ke tabel penjualan
            $penjualan = Penjualan::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => Auth::id(),
                'total_harga' => $totalHarga,
                'status' => 'Selesai',
            ]);

            // Simpan detail item penjualan & kurangi stok produk di database
            $rincianBarisWa = [];
            $rincianItems = [];
            $nomor = 1;

            foreach ($keranjang as $produkId => $qty) {
                $produk = $produkList[$produkId];
                $subtotal = $produk->harga * $qty;

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $qty,
                    'harga_satuan' => $produk->harga,
                    'subtotal' => $subtotal,
                ]);

                $produk->decrement('stok', $qty);

                $rincianBarisWa[] = $nomor . '. ' . $produk->nama . ' (' . $qty . ' pcs) - Rp ' . number_format($subtotal, 0, ',', '.');
                $rincianItems[] = [
                    'nama' => $produk->nama,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
                $nomor++;
            }

            return [
                'kode_transaksi' => $kodeTransaksi,
                'total_harga' => $totalHarga,
                'rincian_baris_wa' => $rincianBarisWa,
                'rincian_items' => $rincianItems,
            ];
        });

        if (isset($hasilCheckout['error'])) {
            return redirect()->route('user.keranjang')->with('error', $hasilCheckout['error']);
        }

        $kodeTransaksi = $hasilCheckout['kode_transaksi'];
        $totalHarga = $hasilCheckout['total_harga'];
        $rincianBarisWa = $hasilCheckout['rincian_baris_wa'];
        $rincianItems = $hasilCheckout['rincian_items'];

        // Susun pesan otomatis WhatsApp ke nomor Admin Kyra Charm (085861040874 -> 6285861040874)
        $namaPembeli = Auth::user()->name;
        $pesanWa = "Halo Admin *Kyra Charm* 🌸,\n"
            . "Saya ingin mengonfirmasi pesanan aksesoris saya:\n\n"
            . "*Kode Transaksi:* " . $kodeTransaksi . "\n"
            . "*Nama Pembeli:* " . $namaPembeli . "\n\n"
            . "*Daftar Aksesoris:*\n"
            . implode("\n", $rincianBarisWa) . "\n\n"
            . "*Total Pembayaran:* Rp " . number_format($totalHarga, 0, ',', '.') . "\n\n"
            . "Terima kasih! ✨";

        $waUrl = 'https://wa.me/6285861040874?text=' . rawurlencode($pesanWa);

        session()->forget('keranjang');

        return redirect()->route('user.pesanan')
            ->with('success', 'Checkout berhasil dengan kode ' . $kodeTransaksi . '! Silakan lanjutkan konfirmasi pesanan via WhatsApp.')
            ->with('checkout_wa', [
                'kode_transaksi' => $kodeTransaksi,
                'nama_pembeli' => $namaPembeli,
                'items' => $rincianItems,
                'total_harga' => $totalHarga,
                'wa_url' => $waUrl,
            ]);
    }

    public function pesanan()
    {
        $pesanan = Penjualan::with(['details.produk.kategori'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.pesanan', compact('pesanan'));
    }

    public function favorit()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            abort(403, 'Fitur favorit hanya tersedia untuk pengunjung dan pembeli.');
        }

        $favoritIds = session('favorit', []);
        $produkFavorit = collect();

        if (!empty($favoritIds)) {
            $produkFavorit = Produk::with('kategori')->whereIn('id', $favoritIds)->get();
        }

        return view('user.favorit', compact('produkFavorit'));
    }

    public function toggleFavorit(Produk $produk)
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            abort(403, 'Fitur favorit hanya tersedia untuk pengunjung dan pembeli.');
        }

        $favorit = session('favorit', []);

        if (in_array($produk->id, $favorit)) {
            $favorit = array_values(array_diff($favorit, [$produk->id]));
            $pesan = 'Aksesoris "' . $produk->nama . '" dihapus dari daftar favorit.';
        } else {
            $favorit[] = $produk->id;
            $pesan = 'Aksesoris "' . $produk->nama . '" disimpan ke daftar favorit.';
        }

        session(['favorit' => $favorit]);

        return back()->with('success', $pesan);
    }
}
