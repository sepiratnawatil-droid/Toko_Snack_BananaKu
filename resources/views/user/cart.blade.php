@extends('layout.user')

@section('title', 'Keranjang BananaKu')

@section('content')
<section class="bk-page-section">
    <div class="container">
        <div class="bk-page-header">
            <h2>Keranjang Belanja</h2>
            <p>Periksa kembali snack pilihanmu sebelum melanjutkan ke checkout.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(empty($items))
            <div class="bk-card p-5 text-center">
                <p class="text-muted mb-3">Keranjang kamu masih kosong.</p>
                <a href="{{ route('user.katalog') }}" class="bk-btn-gold">
                    <i class="fa fa-shopping-bag"></i> Lihat Produk
                </a>
            </div>
        @else
            <div class="bk-card p-4">
                <div class="table-responsive">
                    <table class="table bk-table mb-0">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item['produk']->nama_produk }}</td>
                                    <td>Rp {{ number_format($item['produk']->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item['jumlah'] }}</td>
                                    <td class="fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('user.keranjang.hapus', $item['produk']->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fa fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-4 mt-3 border-top">
                    <a href="{{ route('user.katalog') }}" class="bk-btn-outline">
                        Lanjut Belanja
                    </a>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <h4 class="mb-0">
                            Total: <span style="color:#C48200;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </h4>
                        <a href="{{ route('user.checkout') }}" class="bk-btn-success">
                            Lanjut Checkout <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
