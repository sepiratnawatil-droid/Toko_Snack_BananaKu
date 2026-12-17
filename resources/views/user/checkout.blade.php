@extends('layout.user')

@section('title', 'Checkout BananaKu')

@section('content')
<section class="bk-page-section">
    <div class="container">
        <div class="bk-page-header">
            <h2>Checkout BananaKu</h2>
            <p>Lengkapi informasi pengiriman dan metode pembayaran pesananmu.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Data belum berhasil dikirim:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="bk-card p-4">
                    <h5 class="mb-3">Data Pengiriman</h5>
                    <form action="{{ route('user.checkout.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ old('nama', Auth::user()->name ?? '') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Pengiriman</label>
                            <textarea name="alamat"
                                      rows="3"
                                      class="form-control"
                                      required>{{ old('alamat', Auth::user()->alamat ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text"
                                   name="telepon"
                                   class="form-control"
                                   value="{{ old('telepon', Auth::user()->telepon ?? '') }}"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Metode Pembayaran</label>
                            <select name="pembayaran" class="form-select" required>
                                <option value="">-- Pilih Pembayaran --</option>
                                <option value="COD" @selected(old('pembayaran') === 'COD')>Bayar di Tempat (COD)</option>
                                <option value="Transfer" @selected(old('pembayaran') === 'Transfer')>Transfer Bank</option>
                            </select>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="bk-btn-success">
                                <i class="fa fa-check"></i> Kirim Pesanan
                            </button>
                            <a href="{{ route('user.keranjang') }}" class="bk-btn-outline">
                                Kembali ke Keranjang
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="bk-card p-4">
                    <h5 class="mb-3">Ringkasan Pesanan</h5>
                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>{{ $item['produk']->nama_produk }} <small class="text-muted">({{ $item['jumlah'] }}x)</small></span>
                            <span class="fw-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between align-items-center pt-3 mt-2">
                        <strong class="fs-5">Total</strong>
                        <strong class="fs-5" style="color:#C48200;">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
