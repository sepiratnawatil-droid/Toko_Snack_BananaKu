@extends('layout.admin')

@section('title', 'Edit Produk')
@section('subtitle', 'Perbarui informasi produk')

@section('content')
    <div class="table-card-custom text-start">
        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.produk._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
