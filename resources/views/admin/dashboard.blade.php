@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan performa toko snack BananaKu')

@section('content')
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="card-title">Total Produk</h6>
                        <h3 class="card-value">{{ $totalProduk }}</h3>
                    </div>
                    <div class="card-icon-wrap" style="background:#FFF4D1; color:#B87A00;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="card-title">Produk Tersedia</h6>
                        <h3 class="card-value">{{ $produkTersedia }}</h3>
                    </div>
                    <div class="card-icon-wrap" style="background:#E9F5E3; color:#4D8B31;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="card-title">Produk Habis</h6>
                        <h3 class="card-value">{{ $produkHabis }}</h3>
                    </div>
                    <div class="card-icon-wrap" style="background:#FEE2E2; color:#DC2626;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="card-title">Total Penjualan</h6>
                        <h3 class="card-value">{{ $totalPenjualan }}</h3>
                    </div>
                    <div class="card-icon-wrap" style="background:#F5E8D7; color:#5C2D0C;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="card-title">Total Kategori</h6>
                        <h3 class="card-value">{{ $totalKategori }}</h3>
                    </div>
                    <div class="card-icon-wrap" style="background:#FEF3C7; color:#B45309;">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-card-custom text-start">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="mb-1">Aksi Cepat BananaKu</h5>
                <p class="text-muted mb-0 small">Kelola produk keripik pisang, kategori rasa, dan pantau transaksi pelanggan.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.produk.create') }}" class="btn-custom btn-custom-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Produk
                </a>
                <a href="{{ route('admin.kategori.create') }}" class="btn-custom btn-custom-warning">
                    <i class="bi bi-tags"></i> Tambah Kategori
                </a>
                <a href="{{ route('admin.penjualan.index') }}" class="btn-custom btn-custom-secondary">
                    <i class="bi bi-receipt"></i> Lihat Penjualan
                </a>
            </div>
        </div>
    </div>
@endsection
