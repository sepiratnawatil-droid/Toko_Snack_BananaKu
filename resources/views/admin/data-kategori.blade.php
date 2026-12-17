@extends('layout.admin')

@section('title', 'Data Kategori')
@section('subtitle', 'Data kategori produk BananaKu')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="table-card-custom">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="mb-0">Daftar Kategori</h5>
        <a href="{{ route('admin.kategori.create') }}"
           class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Produk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="table-product-name">{{ $item->nama_kategori }}</td>
                        <td>{{ $item->produk_count }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                   class="btn-custom btn-custom-warning btn-custom-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <button type="button"
                                        class="btn-custom btn-custom-danger btn-custom-sm btn-hapus-kategori"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapusKategori"
                                        data-url="{{ route('admin.kategori.destroy', $item->id) }}"
                                        data-nama="{{ $item->nama_kategori }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Kategori --}}
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-start">
            <form id="formHapusKategori" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-2">Yakin ingin menghapus kategori ini?</p>
                    <p class="fw-bold fs-5 mb-0" id="hapusKategoriNama"></p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn-custom btn-custom-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-danger">
                        <i class="bi bi-trash"></i> Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.btn-hapus-kategori').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('formHapusKategori').action = this.dataset.url;
            document.getElementById('hapusKategoriNama').textContent = this.dataset.nama;
        });
    });
</script>
@endpush
@endsection
