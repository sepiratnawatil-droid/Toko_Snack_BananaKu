@extends('layout.user')

@section('title', 'Katalog BananaKu')

@section('content')
<section class="bk-page-section">
    <div class="container">

        <div class="bk-page-header text-center">
            <h2>Produk BananaKu</h2>
            <p>Keripik pisang renyah dengan berbagai pilihan rasa favorit.</p>
        </div>

        {{-- Filter & Pencarian --}}
        <div class="bk-card p-3 p-md-4 mb-4">
            <form action="{{ route('user.katalog') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control" placeholder="Cari nama keripik pisang..." value="{{ $keyword ?? '' }}">
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Varian Rasa</option>
                        @foreach ($kategoriList as $kat)
                            <option value="{{ $kat->nama_kategori }}" @selected(($kategoriFilter ?? '') === $kat->nama_kategori)>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="bk-btn-primary">
                        <i class="fa fa-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            @forelse ($produk as $item)
            <div class="col-sm-6 col-lg-4">
                <div class="bk-product-card text-center">
                    <div class="bk-product-thumb">
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}">
                        @else
                            <img src="{{ asset('assetsUser/img/banana-varieties.png') }}" alt="{{ $item->nama_produk }}" style="object-fit:contain; padding:12px;">
                        @endif
                    </div>

                    <div class="mb-2">
                        <span class="bk-product-cat">{{ $item->kategori->nama_kategori }}</span>
                    </div>
                    <h5 class="bk-product-title">{{ $item->nama_produk }}</h5>
                    @if ($item->deskripsi)
                        <p class="text-muted small mb-2">{{ Str::limit($item->deskripsi, 70) }}</p>
                    @endif

                    <div class="mt-auto pt-2">
                        <div class="bk-product-price">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </div>
                        <p class="small mb-3 fw-semibold {{ $item->stok > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $item->stok > 0 ? 'Stok tersedia: ' . $item->stok : 'Stok habis' }}
                        </p>

                        <form action="{{ route('user.keranjang.tambah') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $item->id }}">
                            <button type="submit" class="bk-btn-gold w-100" {{ $item->stok < 1 ? 'disabled' : '' }}>
                                <i class="fa fa-cart-plus"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="bk-card p-5 text-center">
                    <p class="mb-3 text-muted">Produk yang kamu cari belum ditemukan.</p>
                    <a href="{{ route('user.katalog') }}" class="bk-btn-outline">Tampilkan Semua Produk</a>
                </div>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('user.keranjang') }}" class="bk-btn-primary">
                <i class="fa fa-shopping-basket"></i> Lihat Keranjang
            </a>
        </div>

    </div>
</section>
@endsection
