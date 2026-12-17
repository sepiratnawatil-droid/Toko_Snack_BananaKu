<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = $this->ambilItemKeranjang();
        $total = collect($items)->sum('subtotal');

        if (empty($items)) {
            return redirect()->route('user.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        return view('user.checkout', compact('items', 'total'));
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
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            $pesanan = DB::transaction(function () use ($request, $cart) {
                $total = 0;
                $itemData = [];

                foreach ($cart as $produkId => $jumlah) {
                    $produk = Produk::where('id', $produkId)->lockForUpdate()->first();

                    if (!$produk || $produk->stok < $jumlah) {
                        throw new \Exception('Stok produk tidak mencukupi untuk "' . ($produk->nama_produk ?? 'produk') . '".');
                    }

                    // Kurangi stok produk di database
                    $produk->decrement('stok', $jumlah);

                    $itemData[] = [
                        'produk_id' => $produk->id,
                        'jumlah' => $jumlah,
                        'harga' => $produk->harga,
                    ];

                    $total += $produk->harga * $jumlah;
                }

                $pesanan = Pesanan::create([
                    'user_id' => auth()->id(),
                    'nama' => $request->nama,
                    'alamat' => $request->alamat,
                    'telepon' => $request->telepon,
                    'pembayaran' => $request->pembayaran,
                    'total' => $total,
                    'status' => 'Diproses',
                ]);

                foreach ($itemData as $item) {
                    PesananItem::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $item['produk_id'],
                        'jumlah' => $item['jumlah'],
                        'harga' => $item['harga'],
                    ]);
                }

                return $pesanan;
            });
        } catch (\Exception $e) {
            return redirect()->route('user.keranjang')
                ->with('error', $e->getMessage());
        }

        // Simpan id pesanan agar tamu bisa melihat riwayatnya
        session()->push('pesanan_terakhir', $pesanan->id);
        session()->forget('cart');

        return redirect()->route('user.pesanan-sukses', $pesanan->id);
    }

    public function sukses(Pesanan $pesanan)
    {
        $pesanan->load('items.produk');

        return view('user.pesanan-sukses', compact('pesanan'));
    }

    private function ambilItemKeranjang(): array
    {
        $cart = session()->get('cart', []);
        $items = [];

        foreach ($cart as $produkId => $jumlah) {
            $produk = Produk::find($produkId);

            if (!$produk) {
                continue;
            }

            $items[] = [
                'produk' => $produk,
                'jumlah' => $jumlah,
                'subtotal' => $produk->harga * $jumlah,
            ];
        }

        return $items;
    }
}
