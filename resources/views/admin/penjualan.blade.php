@extends('layout.admin')

@section('title', 'Data Penjualan')
@section('subtitle', 'Daftar transaksi penjualan BananaKu')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Transaksi</h5>
    </div>
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <span class="table-product-name">{{ $item->nama }}</span>
                            <small class="d-block text-muted">{{ $item->telepon }}</small>
                        </td>
                        <td>{{ $item->pembayaran }}</td>
                        <td class="table-amount">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->status === 'Selesai')
                                <span class="badge-table success">{{ $item->status }}</span>
                            @elseif ($item->status === 'Dibatalkan')
                                <span class="badge-table failed">{{ $item->status }}</span>
                            @else
                                <span class="badge-table pending">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.penjualan.show', $item->id) }}"
                               class="btn-custom btn-custom-primary btn-custom-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada transaksi penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
