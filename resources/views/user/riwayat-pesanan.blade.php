
@extends('layout.user')

@section('title', 'Riwayat Pesanan BananaKu')

@section('content')
<div class="container py-5">

    <h2 class="mb-4">Riwayat Pesanan</h2>

    @if(empty($riwayat))
        <div class="alert alert-info">
            Belum ada riwayat pesanan.
        </div>

        <a href="{{ route('user.katalog-buku') }}" class="btn btn-primary">
            Mulai Belanja
        </a>
    @else

        @foreach($riwayat as $index => $pesanan)
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between">
                    <strong>Pesanan #{{ $index + 1 }}</strong>
                    <span class="badge bg-success">Berhasil</span>
                </div>

                <div class="card-body">
                    <p><strong>Nama:</strong> {{ $pesanan['nama'] }}</p>
                    <p><strong>Tanggal:</strong> {{ $pesanan['tanggal'] }}</p>
                    <p><strong>Pembayaran:</strong> {{ $pesanan['pembayaran'] }}</p>

                    <hr>

                    @php
                        $total = 0;
                    @endphp

                    @foreach($pesanan['produk'] as $produk)
                        @php
                            $subtotal = $produk['harga'] * $produk['jumlah'];
                            $total += $subtotal;
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $produk['nama'] }} ({{ $produk['jumlah'] }}x)</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <hr>

                    <h5 class="text-end">
                        Total: Rp {{ number_format($total, 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        @endforeach

    @endif

</div>
@endsection
