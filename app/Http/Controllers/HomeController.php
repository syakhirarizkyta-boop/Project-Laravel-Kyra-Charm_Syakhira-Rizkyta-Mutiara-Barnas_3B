<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $kategori = KategoriProduk::withCount('produk')->orderBy('nama_kategori')->get();
        $produkTerbaru = Produk::with('kategori')->latest()->take(8)->get();
        $produkUnggulan = Produk::with('kategori')->where('stok', '>', 0)->first();

        return view('user.beranda', compact('kategori', 'produkTerbaru', 'produkUnggulan'));
    }

    public function katalog(Request $request)
    {
        $kategori = KategoriProduk::withCount('produk')->orderBy('nama_kategori')->get();
        $sort = $request->input('sort', $request->input('urut', 'terbaru'));

        $produk = Produk::with('kategori')
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', '%' . $q . '%');
            })
            ->when($request->kategori, function ($query, $kategoriId) {
                $query->where('kategori_produk_id', $kategoriId);
            })
            ->when($request->filled('min_harga'), function ($query) use ($request) {
                $query->where('harga', '>=', (int) $request->min_harga);
            })
            ->when($request->filled('max_harga'), function ($query) use ($request) {
                $query->where('harga', '<=', (int) $request->max_harga);
            })
            ->when($sort, function ($query, $sortValue) {
                if (in_array($sortValue, ['termurah', 'harga_asc'])) {
                    $query->orderBy('harga', 'asc');
                } elseif (in_array($sortValue, ['termahal', 'harga_desc'])) {
                    $query->orderBy('harga', 'desc');
                } else {
                    $query->latest();
                }
            }, function ($query) {
                $query->latest();
            })
            ->paginate(8)
            ->withQueryString();

        return view('user.katalog', compact('produk', 'kategori'));
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori');

        $produkSerupa = Produk::with('kategori')
            ->where('kategori_produk_id', $produk->kategori_produk_id)
            ->where('id', '!=', $produk->id)
            ->take(4)
            ->get();

        return view('user.produk.show', compact('produk', 'produkSerupa'));
    }
}
