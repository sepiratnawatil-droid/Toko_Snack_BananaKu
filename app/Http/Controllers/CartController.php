<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $items = [];
        $total = 0;

        foreach ($cart as $produkId => $jumlah) {
            $produk = Produk::find($produkId);

            if (!$produk) {
                continue;
            }

            $subtotal = $produk->harga * $jumlah;
            $total += $subtotal;

            $items[] = [
                'produk' => $produk,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];
        }

        return view('user.cart', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < 1) {
            return redirect()->back()->with('error', 'Stok produk habis.');
        }

        $cart = session()->get('cart', []);
        $jumlahSekarang = $cart[$produk->id] ?? 0;

        if ($jumlahSekarang >= $produk->stok) {
            return redirect()->back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cart[$produk->id] = $jumlahSekarang + 1;
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}