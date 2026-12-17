@extends('layout.user')

@section('title', 'Riwayat Pesanan BananaKu')

@section('content')
<section class="bk-page-section">
    <div class="container">
        <div class="bk-page-header">
            <h2>Riwayat Pesanan</h2>
            <p>Pantau daftar pesanan keripik pisang yang pernah kamu buat.</p>
        </div>

        @if($pesanan->isEmpty())
            <div class="bk-card p-5 text-center">
                <p class="text-muted mb-3">Belum ada riwayat pesanan.</p>
                <a href="{{ route('user.katalog') }}" class="bk-btn-gold">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="d-flex flex-column gap-4">
                @foreach($pesanan as $item)
                    <div class="bk-card p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                            <div>
                                <strong class="fs-5" style="color:#4A2511;">Pesanan #{{ $item->id }}</strong>
                                <span class="text-muted small ms-2">{{ $item->created_at->format('d-m-Y H:i') }}</span>
                            </div>
                            @if ($item->status === 'Selesai')
                                <span class="bk-badge-status bk-badge-success">{{ $item->status }}</span>
                            @elseif ($item->status === 'Dibatalkan')
                                <span class="bk-badge-status bk-badge-danger">{{ $item->status }}</span>
                            @else
                                <span class="bk-badge-status bk-badge-warning">{{ $item->status }}</span>
                            @endif
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nama:</strong> {{ $item->nama }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Pembayaran:</strong> {{ $item->pembayaran }}</p>
                            </div>
                        </div>

                        @foreach($item->items as $produkItem)
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span>{{ $produkItem->produk->nama_produk }} ({{ $produkItem->jumlah }}x)</span>
                                <span class="fw-semibold">Rp {{ number_format($produkItem->harga * $produkItem->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach

                        <div class="text-end pt-3">
                            <h5 class="mb-0">
                                Total: <span style="color:#C48200;">Rp {{ number_format($item->total, 0, ',', '.') }}</span>
                            </h5>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
