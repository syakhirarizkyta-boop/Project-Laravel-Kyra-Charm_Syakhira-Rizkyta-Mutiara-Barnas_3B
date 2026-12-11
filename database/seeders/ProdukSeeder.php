<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gelangKalungId = KategoriProduk::where('nama_kategori', 'Gelang & Kalung')->value('id') ?? 1;
        $antingCincinId = KategoriProduk::where('nama_kategori', 'Anting & Cincin')->value('id') ?? 2;
        $bagCharmRambutId = KategoriProduk::where('nama_kategori', 'Bag Charm & Rambut')->value('id') ?? 3;

        $daftarProdukUnik = [
            // ===== Kategori 1: Gelang & Kalung =====
            // 1. item-1.jpg
            [
                'kategori_produk_id' => $gelangKalungId,
                'nama' => 'Gelang Manik Mutiara Pastel',
                'deskripsi' => 'Gelang tangan handmade perpaduan mutiara sintetis berkilau dan manik akrilik warna pastel lembut dengan pengait lobster anti karat.',
                'harga' => 45000,
                'stok' => 20,
                'gambar' => 'images/produk/item-1.jpg',
            ],
            // 2. item-2.jpg
            [
                'kategori_produk_id' => $gelangKalungId,
                'nama' => 'Kalung Liontin Kupu-Kupu Lilac',
                'deskripsi' => 'Kalung rantai tipis lapis perak dengan liontin kupu-kupu enamel ungu lilac yang memberikan kesan manis dan feminin di setiap penampilan.',
                'harga' => 75000,
                'stok' => 14,
                'gambar' => 'images/produk/item-2.jpg',
            ],
            // 3. item-3.jpg
            [
                'kategori_produk_id' => $gelangKalungId,
                'nama' => 'Gelang Rantai Charm Hati Silver',
                'deskripsi' => 'Gelang rantai titanium warna silver minimalis dilengkapi gantungan charm berbentuk hati mungil yang tahan air dan tidak mudah pudar.',
                'harga' => 55000,
                'stok' => 18,
                'gambar' => 'images/produk/item-3.jpg',
            ],
            // 4. item-4.jpg
            [
                'kategori_produk_id' => $gelangKalungId,
                'nama' => 'Kalung Choker Pita Satin Pink',
                'deskripsi' => 'Kalung choker bergaya coquette dengan detail pita satin baby pink dan untaian mutiara mungil yang nyaman dipakai sepanjang hari.',
                'harga' => 60000,
                'stok' => 12,
                'gambar' => 'images/produk/item-4.jpg',
            ],

            // ===== Kategori 2: Anting & Cincin =====
            // 5. item-5.jpg
            [
                'kategori_produk_id' => $antingCincinId,
                'nama' => 'Anting Bunga Akrilik Transparan',
                'deskripsi' => 'Anting tusuk kelopak bunga akrilik bening dengan putik mutiara di bagian tengah, sangat ringan di telinga dan cocok untuk gaya kasual.',
                'harga' => 38000,
                'stok' => 22,
                'gambar' => 'images/produk/item-5.jpg',
            ],
            // 6. item-6.jpg
            [
                'kategori_produk_id' => $antingCincinId,
                'nama' => 'Set Cincin Resin Pastel (Isi 3)',
                'deskripsi' => 'Satu set berisi 3 cincin resin warna pink, lilac, dan cream dengan aksen glitter halus yang dapat dipakai bersamaan maupun terpisah.',
                'harga' => 42000,
                'stok' => 16,
                'gambar' => 'images/produk/item-6.jpg',
            ],
            // 7. item-7.jpg
            [
                'kategori_produk_id' => $antingCincinId,
                'nama' => 'Anting Stud Mutiara Mini Elegan',
                'deskripsi' => 'Anting stud mutiara air tawar sintetis ukuran mini dengan jarum silver S925 hypoallergenic yang aman untuk kulit telinga sensitif.',
                'harga' => 48000,
                'stok' => 15,
                'gambar' => 'images/produk/item-7.jpg',
            ],
            // 8. item-8.jpg (Stok 0 untuk tes badge Habis)
            [
                'kategori_produk_id' => $antingCincinId,
                'nama' => 'Cincin Adjustable Permata Lilac',
                'deskripsi' => 'Cincin model terbuka (adjustable) yang dapat disesuaikan dengan ukuran jari, dihiasi batu zirconia potongan oval berwarna ungu lilac.',
                'harga' => 50000,
                'stok' => 0,
                'gambar' => 'images/produk/item-8.jpg',
            ],

            // ===== Kategori 3: Bag Charm & Rambut =====
            // 9. item-9.jpg
            [
                'kategori_produk_id' => $bagCharmRambutId,
                'nama' => 'Bag Charm Pita & Mutiara Coquette',
                'deskripsi' => 'Gantungan tas estetik rangkaian manik mutiara, pita akrilik pink, dan charm hati untuk mempercantik totebag maupun shoulder bag.',
                'harga' => 45000,
                'stok' => 19,
                'gambar' => 'images/produk/item-9.jpg',
            ],
            // 10. item-10.jpg
            [
                'kategori_produk_id' => $bagCharmRambutId,
                'nama' => 'Jepit Rambut Jedai Bunga Pastel',
                'deskripsi' => 'Jepit rambut model bunga kamboja warna gradasi pastel dengan cengkeraman kuat namun tidak membuat rambut patah atau sakit.',
                'harga' => 28000,
                'stok' => 25,
                'gambar' => 'images/produk/item-10.jpg',
            ],
            // 11. item-11.jpg
            [
                'kategori_produk_id' => $bagCharmRambutId,
                'nama' => 'Scrunchie Sutra Lilac Premium',
                'deskripsi' => 'Ikat rambut scrunchie berbahan satin sutra lembut warna lilac yang berkilau, menjaga rambut tetap rapi tanpa meninggalkan bekas ikatan.',
                'harga' => 25000,
                'stok' => 24,
                'gambar' => 'images/produk/item-11.jpg',
            ],
            // 12. item-12.jpg
            [
                'kategori_produk_id' => $bagCharmRambutId,
                'nama' => 'Gantungan Tas Boneka Kelinci Mini',
                'deskripsi' => 'Bag charm boneka kelinci bulu halus warna putih krem lengkap dengan pita leher pink dan ring gantungan besi warna rose gold.',
                'harga' => 65000,
                'stok' => 9,
                'gambar' => 'images/produk/item-12.jpg',
            ],
        ];

        foreach ($daftarProdukUnik as $item) {
            Produk::create($item);
        }
    }
}
