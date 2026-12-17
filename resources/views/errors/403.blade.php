@extends('layout.user')

@section('title', 'Akses Ditolak - BananaKu')

@section('content')
    <section class="bk-page-section">
        <div class="container text-center">
            <div class="bk-card p-5 mx-auto" style="max-width: 560px;">
                <h1 class="display-1 fw-bold text-danger mb-2">403</h1>
                <h3 class="mb-3">Akses Ditolak</h3>
                <p class="mb-4 text-muted">
                    {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
                </p>
                <a href="{{ route('user.beranda') }}" class="bk-btn-gold">Kembali ke Beranda</a>
            </div>
        </div>
    </section>
@endsection
