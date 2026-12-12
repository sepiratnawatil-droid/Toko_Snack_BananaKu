
@extends('layout.user')

@section('title', 'Checkout BananaKu')

@section('content')
<div class="container py-5">

    <h2 class="mb-4">Checkout BananaKu</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum berhasil dikirim:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.checkout.proses') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ old('nama') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Pengiriman</label>
            <textarea name="alamat"
                      class="form-control"
                      required>{{ old('alamat') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="text"
                   name="telepon"
                   class="form-control"
                   value="{{ old('telepon') }}"
                   required>
        </div>

<div class="mb-3">
    <label class="form-label">Metode Pembayaran</label>
    <select name="pembayaran" class="form-control" required>
        <option value="">-- Pilih Pembayaran --</option>
        <option value="COD">Bayar di Tempat (COD)</option>
        <option value="Transfer">Transfer Bank</option>
    </select>
</div>

        <button type="submit" class="btn btn-success">
            Kirim Pesanan
        </button>

        <a href="{{ route('user.keranjang') }}"
           class="btn btn-secondary">
            Kembali ke Keranjang
        </a>
    </form>

</div>
@endsection
