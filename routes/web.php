
<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


// ===== POV USER ===== //

Route::get('/', [HomeController::class, 'beranda'])
    ->name('user.beranda');

Route::get('/katalog-buku', [HomeController::class, 'katalogBuku'])
    ->name('user.katalog-buku');


// ===== KERANJANG ===== //

Route::get('/keranjang', [CartController::class, 'index'])
    ->name('user.keranjang');

Route::post('/keranjang/tambah', [CartController::class, 'add'])
    ->name('user.keranjang.tambah');

Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
    ->name('user.keranjang.hapus');


// ===== CHECKOUT ===== //

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('user.checkout');

Route::post('/checkout/proses', [CheckoutController::class, 'proses'])
    ->name('user.checkout.proses');


// ===== RIWAYAT PESANAN ===== //
Route::get('/checkout', [CheckoutController::class, 'index'])->name('user.checkout');
Route::post('/checkout/proses', [CheckoutController::class, 'proses'])->name('user.checkout.proses');
Route::get('/riwayat-pesanan', [RiwayatPesananController::class, 'index'])
    ->name('user.riwayat-pesanan');



// ===== PENGARAH SETELAH LOGIN ===== //

Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');


// ===== PROFILE ===== //

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ===== POV ADMIN ===== //

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('buku', BukuController::class);

        Route::resource('kategori', KategoriController::class);

    });


// ===== AUTH ===== //

require __DIR__.'/auth.php';
