<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda()
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $produkTersedia = Produk::where('stok', '>', 0)->count();

        return view('user.home', compact('totalProduk', 'totalKategori', 'produkTersedia'));
    }

    public function katalog(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));
        $kategoriFilter = trim((string) $request->query('kategori', ''));

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        $produk = Produk::with('kategori')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_produk', 'like', '%' . $keyword . '%')
                      ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                });
            })
            ->when($kategoriFilter !== '', function ($query) use ($kategoriFilter) {
                $query->whereHas('kategori', function ($q) use ($kategoriFilter) {
                    $q->where('nama_kategori', $kategoriFilter)
                      ->orWhere('id', $kategoriFilter);
                });
            })
            ->latest()
            ->get();

        return view('user.produk.katalog', compact('produk', 'kategoriList', 'keyword', 'kategoriFilter'));
    }
}
