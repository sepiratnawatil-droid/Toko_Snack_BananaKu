@extends('layout.admin')

@section('title', 'Detail Produk')
@section('subtitle', 'Informasi lengkap produk')

@section('content')
    <div class="table-card-custom text-start">
        <div class="row g-4 align-items-center">
            <div class="col-md-4">
                @if ($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}"
                        alt="{{ $produk->nama_produk }}"
                        class="img-fluid rounded">
                @else
                    <p class="text-muted">Belum ada gambar produk.</p>
                @endif
            </div>

            <div class="col-md-8">
                <h3>{{ $produk->nama_produk }}</h3>

                <p><strong>Kategori:</strong> {{ $produk->kategori->nama_kategori }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                <p><strong>Stok:</strong> {{ $produk->stok }}</p>
                <p><strong>Deskripsi:</strong> {{ $produk->deskripsi ?? '-' }}</p>

                @if ($produk->stok > 0)
                    <span class="badge-table success">Tersedia</span>
                @else
                    <span class="badge-table failed">Habis</span>
                @endif

                <div class="mt-4">
                    <a href="{{ route('admin.produk.index') }}"
                       class="btn-custom btn-custom-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
