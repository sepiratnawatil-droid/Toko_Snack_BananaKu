@extends('layout.admin')

@section('title', 'Detail Penjualan')
@section('subtitle', 'Detail transaksi penjualan #' . $pesanan->id)

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-card-custom text-start">

    <div class="row mb-4">
        <div class="col-md-6">
            <h5>Data Pembeli</h5>
            <p class="mb-1"><strong>Nama:</strong> {{ $pesanan->nama }}</p>
            <p class="mb-1"><strong>Alamat:</strong> {{ $pesanan->alamat }}</p>
            <p class="mb-1"><strong>Telepon:</strong> {{ $pesanan->telepon }}</p>
        </div>
        <div class="col-md-6">
            <h5>Data Pesanan</h5>
            <p class="mb-1"><strong>Tanggal:</strong> {{ $pesanan->created_at->format('d-m-Y H:i') }}</p>
            <p class="mb-1"><strong>Pembayaran:</strong> {{ $pesanan->pembayaran }}</p>
            <p class="mb-1"><strong>Status:</strong> {{ $pesanan->status }}</p>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanan->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="table-product-name">{{ $item->produk->nama_produk }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td class="table-amount">Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2">
        <form action="{{ route('admin.penjualan.status', $pesanan->id) }}" method="POST" class="d-flex flex-wrap gap-2">
            @csrf
            @method('PATCH')
            <select name="status" class="form-select" style="width: 200px;">
                @foreach (['Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $status)
                    <option value="{{ $status }}" @selected($pesanan->status === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check2-circle"></i> Update Status
            </button>
        </form>

        <a href="{{ route('admin.penjualan.index') }}" class="btn-custom btn-custom-secondary">
            Kembali
        </a>
    </div>
</div>
@endsection
