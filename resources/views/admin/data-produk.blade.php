@extends('layout.admin')

@section('title', 'Data Produk')
@section('subtitle', 'Data produk keripik pisang yang tersedia')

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

    <form action="{{ route('admin.produk.index') }}" method="GET"
          class="d-flex gap-2">
        <input type="text"
               name="keyword"
               class="form-control"
               placeholder="Cari nama produk..."
               value="{{ $keyword ?? '' }}">

        <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-search"></i> Cari
        </button>
    </form>

    <a href="{{ route('admin.produk.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>

</div>

    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($produk as $item)
            <tr>
              <td>{{ $produk->firstItem() + $loop->index }}</td>
              <td>
                @if ($item->gambar)
                  <img src="{{ asset('storage/' . $item->gambar) }}"
                       alt="{{ $item->nama_produk }}"
                       width="50" class="rounded">
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td class="table-product-name">{{ $item->nama_produk }}</td>
              <td>{{ $item->kategori->nama_kategori }}</td>
              <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
              <td>{{ $item->stok }}</td>
              <td>
                @if ($item->stok > 0)
                  <span class="badge-table success">Tersedia</span>
                @else
                  <span class="badge-table failed">Habis</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.produk.show', $item->id) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-eye"></i> Detail
                  </a>
                  <a href="{{ route('admin.produk.edit', $item->id) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <button type="button"
                          class="btn-custom btn-custom-danger btn-custom-sm btn-hapus-produk"
                          data-bs-toggle="modal"
                          data-bs-target="#modalHapusProduk"
                          data-url="{{ route('admin.produk.destroy', $item->id) }}"
                          data-nama="{{ $item->nama_produk }}">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center">Belum ada data produk.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">
      {{ $produk->links() }}
    </div>
  </div>

  {{-- Modal Konfirmasi Hapus Produk --}}
  <div class="modal fade" id="modalHapusProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-start">
        <form id="formHapusProduk" method="POST" action="">
          @csrf
          @method('DELETE')
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body text-center py-4">
            <p class="mb-2">Yakin ingin menghapus produk ini?</p>
            <p class="fw-bold fs-5 mb-0" id="hapusProdukNama"></p>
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
    document.querySelectorAll('.btn-hapus-produk').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.getElementById('formHapusProduk').action = this.dataset.url;
        document.getElementById('hapusProdukNama').textContent = this.dataset.nama;
      });
    });
  </script>
  @endpush
@endsection
