@extends('layout.user')

@section('title', 'Pesanan Berhasil - BananaKu')

@section('content')
<section class="bk-page-section">
    <div class="container">
        <div class="bk-card mx-auto p-4 p-md-5" style="max-width: 720px;">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width:68px;height:68px;background:#E9F5E3;color:#4D8B31;font-size:30px;">
                    <i class="fa fa-check"></i>
                </div>
                <h2 class="mb-2" style="color:#4D8B31;">Pesanan Berhasil!</h2>
                <p class="mb-1">Terima kasih, <strong>{{ $pesanan->nama }}</strong>.</p>
                <p class="text-muted">Pesanan BananaKu kamu telah berhasil dibuat.</p>
            </div>

            <hr>

            <div class="text-start">
                <h5 class="mb-3">Detail Pesanan</h5>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Nama:</strong> {{ $pesanan->nama }}</p>
                        <p class="mb-1"><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
                        <p class="mb-1"><strong>Telepon:</strong> {{ $pesanan->telepon }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-1"><strong>Pembayaran:</strong> {{ $pesanan->pembayaran }}</p>
                        <p class="mb-1"><strong>Tanggal:</strong> {{ $pesanan->created_at->format('d-m-Y H:i') }}</p>
                        <p class="mb-1"><strong>Status:</strong> <span class="bk-badge-status bk-badge-warning">{{ $pesanan->status }}</span></p>
                    </div>
                </div>

                <h5 class="mt-4 mb-2">Produk Dipesan</h5>
                @foreach($pesanan->items as $item)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $item->produk->nama_produk }} ({{ $item->jumlah }}x)</span>
                        <span class="fw-semibold">Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</span>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-3 pt-2">
                    <strong class="fs-5">Total Pembayaran</strong>
                    <strong class="fs-5" style="color:#4D8B31;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4 pt-2">
                <a href="{{ route('user.katalog') }}" class="bk-btn-gold">
                    <i class="fa fa-shopping-bag"></i> Belanja Lagi
                </a>
                <a href="{{ route('user.riwayat-pesanan') }}" class="bk-btn-primary">
                    Lihat Riwayat Pesanan
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
