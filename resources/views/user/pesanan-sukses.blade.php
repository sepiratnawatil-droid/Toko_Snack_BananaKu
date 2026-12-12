
@extends('layout.user')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body text-center p-5">

            <h2 class="text-success mb-3">
                Pesanan Berhasil!
            </h2>

            <p>
                Terima kasih, <strong>{{ $pesanan['nama'] }}</strong>.
            </p>

            <p>
                Pesanan BananaKu kamu telah berhasil dikirim.
            </p>

            <hr>

            <div class="text-start">
                <h5>Detail Pesanan</h5>

                <p>
                    <strong>Nama:</strong>
                    {{ $pesanan['nama'] }}
                </p>

                <p>
                    <strong>Alamat:</strong>
                    {{ $pesanan['alamat'] }}
                </p>

                <p>
                    <strong>Telepon:</strong>
                    {{ $pesanan['telepon'] }}
                </p>

                <p>
                    <strong>Pembayaran:</strong>
                    {{ $pesanan['pembayaran'] }}
                </p>

                <p>
                    <strong>Tanggal:</strong>
                    {{ $pesanan['tanggal'] }}
                </p>

                @php
    $total = 0;
    foreach ($pesanan['produk'] as $item) {
        $total += $item['harga'] * $item['jumlah'];
    }
@endphp
                <h5 class="mt-4">Produk Dipesan</h5>


                @foreach($pesanan['produk'] as $produk)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>
                            {{ $produk['nama'] }}
                            ({{ $produk['jumlah'] }}x)
                        </span>

                        <span>
                            Rp {{ number_format($produk['harga'] * $produk['jumlah'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between mt-3 pt-3 border-top">
    <strong>Total Pembayaran</strong>
    <strong class="text-success">
        Rp {{ number_format($total, 0, ',', '.') }}
    </strong>
</div>
            </div>

            <a href="{{ route('user.katalog-buku') }}"
               class="btn btn-success mt-4">
                Belanja Lagi
            </a>

        </div>
    </div>
<div class="text-center mt-4">
    <a href="{{ route('user.riwayat-pesanan') }}" class="btn btn-primary">
        Lihat Riwayat Pesanan
    </a>
</div>
</div>
@endsection
