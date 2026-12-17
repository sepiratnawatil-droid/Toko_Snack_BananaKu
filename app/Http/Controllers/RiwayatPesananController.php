<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class RiwayatPesananController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            $pesanan = Pesanan::with('items.produk')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        } else {
            $ids = session()->get('pesanan_terakhir', []);
            $pesanan = Pesanan::with('items.produk')
                ->whereIn('id', $ids)
                ->latest()
                ->get();
        }

        return view('user.riwayat-pesanan', compact('pesanan'));
    }
}