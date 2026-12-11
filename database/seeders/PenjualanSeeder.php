<?php

namespace Database\Seeders;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pembeli = User::where('role', 'user')->first();
        $produk1 = Produk::first();
        $produk2 = Produk::skip(8)->first() ?? Produk::skip(1)->first();

        if ($pembeli && $produk1 && $produk2) {
            $subtotal1 = $produk1->harga * 2;
            $subtotal2 = $produk2->harga * 1;
            $total = $subtotal1 + $subtotal2;

            $penjualan = Penjualan::create([
                'kode_transaksi' => 'TRX-' . now()->format('Ymd') . '-001',
                'user_id' => $pembeli->id,
                'total_harga' => $total,
                'status' => 'Selesai',
            ]);

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $produk1->id,
                'jumlah' => 2,
                'harga_satuan' => $produk1->harga,
                'subtotal' => $subtotal1,
            ]);

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $produk2->id,
                'jumlah' => 1,
                'harga_satuan' => $produk2->harga,
                'subtotal' => $subtotal2,
            ]);
        }
    }
}
