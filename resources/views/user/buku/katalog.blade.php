@extends('layout.user')

@section('title', 'Katalog BananaKu')

@section('content')
<section class="section-padding">
    <div class="container">

        <div class="section-title text-center">
            <h2>Produk BananaKu</h2>
            <p>Keripik pisang renyah dengan berbagai pilihan rasa.</p>
        </div>

        <div class="row g-4">

            @php
                $produk = [
                    ['id'=>1, 'nama'=>'Keripik Pisang Original', 'harga'=>15000, 'gambar'=>'original.jpg'],
                    ['id'=>2, 'nama'=>'Keripik Pisang Coklat', 'harga'=>18000, 'gambar'=>'coklat.jpg'],
                    ['id'=>3, 'nama'=>'Keripik Pisang Keju', 'harga'=>18000, 'gambar'=>'keju.jpg'],
                ];
            @endphp

            @foreach ($produk as $item)
            <div class="col-md-4">
                <div class="table-card-custom h-100 text-center p-3">

                    <div class="bg-light rounded mb-3 d-flex align-items-center justify-content-center"
                         style="height:220px">
                        <span class="text-muted">Produk BananaKu</span>
                    </div>

                    <h5>{{ $item['nama'] }}</h5>

                    <p class="fw-bold text-primary">
                        Rp {{ number_format($item['harga'],0,',','.') }}
                    </p>

                    <form action="{{ route('user.keranjang.tambah') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $item['id'] }}">
                        <input type="hidden" name="nama" value="{{ $item['nama'] }}">
                        <input type="hidden" name="harga" value="{{ $item['harga'] }}">

                        <button type="submit" class="btn btn-primary">
                            Tambah ke Keranjang
                        </button>
                    </form>

                </div>
            </div>
            @endforeach

        </div>

        <div class="text-center mt-5">
            <a href="{{ route('user.keranjang') }}" class="btn btn-dark">
                Lihat Keranjang
            </a>
        </div>

    </div>
</section>
@endsection