<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $produkTersedia = Produk::where('stok', '>', 0)->count();
        $produkHabis = Produk::where('stok', 0)->count();
        $totalKategori = Kategori::count();
        $totalPenjualan = Pesanan::count();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkTersedia',
            'produkHabis',
            'totalKategori',
            'totalPenjualan'
        ));
    }
}