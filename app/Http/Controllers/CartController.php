<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('user.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $id = $request->input('id');
        $nama = $request->input('nama');
        $harga = (int)$request->input('harga');

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                'nama' => $nama,
                'harga' => $harga,
                'jumlah' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }
}