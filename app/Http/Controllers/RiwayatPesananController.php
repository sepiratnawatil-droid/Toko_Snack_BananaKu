<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiwayatPesananController extends Controller
{
    public function index()
    {
        $riwayat = session()->get('riwayat_pesanan', []);

        return view('user.riwayat-pesanan', compact('riwayat'));
    }
}