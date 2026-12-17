<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with('items.produk')
            ->latest()
            ->get();

        return view('admin.penjualan', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('items.produk');

        return view('admin.penjualan-detail', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Dikirim,Selesai,Dibatalkan',
        ]);

        $pesanan->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
