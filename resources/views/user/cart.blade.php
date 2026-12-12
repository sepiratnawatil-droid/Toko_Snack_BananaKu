@extends('layout.user')

@section('title', 'Keranjang BananaKu')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Keranjang Belanja</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="alert alert-info">
            Keranjang kamu masih kosong.
        </div>
        <a href="{{ route('user.katalog-buku') }}" class="btn btn-primary">
            Lihat Produk
        </a>
    @else
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp

                    @foreach($cart as $id => $item)
                        @php
                            $subtotal = $item['harga'] * $item['jumlah'];
                            $total += $subtotal;
                        @endphp

                        <tr>
                            <td>{{ $item['nama'] }}</td>
                            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td>{{ $item['jumlah'] }}</td>
                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('user.keranjang.hapus', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h4 class="text-end">
            Total: Rp {{ number_format($total, 0, ',', '.') }}
        </h4>
        <div class="text-end mt-3">
    <a href="{{ route('user.checkout') }}" class="btn btn-success">
        Lanjut Checkout
    </a>
</div>

        
    @endif
</div>
@endsection