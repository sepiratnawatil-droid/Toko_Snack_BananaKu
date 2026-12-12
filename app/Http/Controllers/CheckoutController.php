<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.keranjang')
                ->with('success', 'Keranjang masih kosong.');
        }

        return view('user.checkout', compact('cart'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'pembayaran' => 'required|in:COD,Transfer',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.keranjang')
                ->with('success', 'Keranjang masih kosong.');
        }

        $pesanan = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'pembayaran' => $request->pembayaran,
            'produk' => $cart,
            'tanggal' => now()->format('d-m-Y H:i'),
        ];

        session()->put('pesanan_terakhir', $pesanan);
        session()->push('riwayat_pesanan', $pesanan);
        session()->forget('cart');

        return view('user.pesanan-sukses', compact('pesanan'));
    }
}
