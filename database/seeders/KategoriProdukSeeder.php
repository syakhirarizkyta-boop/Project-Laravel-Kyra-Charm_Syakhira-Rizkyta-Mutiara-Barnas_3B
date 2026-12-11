<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            'Gelang & Kalung',
            'Anting & Cincin',
            'Bag Charm & Rambut',
        ];

        foreach ($kategori as $nama) {
            KategoriProduk::create([
                'nama_kategori' => $nama,
            ]);
        }
    }
}
