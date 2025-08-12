<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\UtamaController::class, 'index'])->name('utama');

Route::prefix('admin')->middleware('auth', 'role:admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/pemilik', [App\Http\Controllers\Admin\PemilikController::class, 'index'])->name('admin.pemilik');
    Route::post('/pemilik/store', [App\Http\Controllers\Admin\PemilikController::class, 'store'])->name('admin.pemilikStore');
    Route::get('/pemilik/{pemilik}/edit', [App\Http\Controllers\Admin\PemilikController::class, 'edit'])->name('admin.pemilikEdit');
    Route::put('/pemilik/{pemilik}/update', [App\Http\Controllers\Admin\PemilikController::class, 'update'])->name('admin.pemilikUpdate');
    Route::delete('/pemilik/{pemilik}/destroy', [App\Http\Controllers\Admin\PemilikController::class, 'destroy'])->name('admin.pemilikDestroy');

    Route::get('/kasir', [App\Http\Controllers\Admin\KasirController::class, 'index'])->name('admin.kasir');
    Route::post('/kasir/store', [App\Http\Controllers\Admin\KasirController::class, 'store'])->name('admin.kasirStore');
    Route::get('/kasir/{kasir}/edit', [App\Http\Controllers\Admin\KasirController::class, 'edit'])->name('admin.kasirEdit');
    Route::put('/kasir/{kasir}/update', [App\Http\Controllers\Admin\KasirController::class, 'update'])->name('admin.kasirUpdate');
    Route::delete('/kasir/{kasir}/destroy', [App\Http\Controllers\Admin\KasirController::class, 'destroy'])->name('admin.kasirDestroy');

    Route::get('/kategori', [App\Http\Controllers\Admin\KategoriController::class, 'index'])->name('admin.kategori');
    Route::post('/kategori/store', [App\Http\Controllers\Admin\KategoriController::class, 'store'])->name('admin.kategoriStore');
    Route::get('/kategori/{kategori}/edit', [App\Http\Controllers\Admin\KategoriController::class, 'edit'])->name('admin.kategoriEdit');
    Route::put('/kategori/{kategori}/update', [App\Http\Controllers\Admin\KategoriController::class, 'update'])->name('admin.kategoriUpdate');
    Route::delete('/kategori/{kategori}/destroy', [App\Http\Controllers\Admin\KategoriController::class, 'destroy'])->name('admin.kategoriDestroy');

    Route::get('/produk', [App\Http\Controllers\Admin\ProdukController::class, 'index'])->name('admin.produk');
    Route::post('/produk/store', [App\Http\Controllers\Admin\ProdukController::class, 'store'])->name('admin.produkStore');
    Route::get('/produk/{produk}/edit', [App\Http\Controllers\Admin\ProdukController::class, 'edit'])->name('admin.produkEdit');
    Route::put('/produk/{produk}/update', [App\Http\Controllers\Admin\ProdukController::class, 'update'])->name('admin.produkUpdate');
    Route::delete('/produk/{produk}/destroy', [App\Http\Controllers\Admin\ProdukController::class, 'destroy'])->name('admin.produkDestroy');
});

Route::prefix('pemilik')->middleware('auth', 'role:pemilik')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Pemilik\DashboardController::class, 'index'])->name('pemilik.dashboard');

    Route::get('/menu', [App\Http\Controllers\Pemilik\MenuController::class, 'index'])->name('pemilik.menu');

    Route::get('/laporan', [App\Http\Controllers\Pemilik\LaporanController::class, 'index'])->name('pemilik.laporan');
    Route::get('/laporan/periode/{date_range}', [App\Http\Controllers\Pemilik\LaporanController::class, 'periode'])->name('pemilik.laporanPeriode');
});

Route::prefix('kasir')->middleware('auth', 'role:kasir')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Kasir\DashboardController::class, 'index'])->name('kasir.dashboard');

    Route::get('/menu', [App\Http\Controllers\Kasir\MenuController::class, 'index'])->name('kasir.menu');

    Route::get('/pesanan', [App\Http\Controllers\Kasir\PesananController::class, 'index'])->name('kasir.pesanan');
    Route::get('/pesanan/{invoice}/struk', [App\Http\Controllers\Kasir\PesananController::class, 'struk'])->name('kasir.struk');

    Route::get('/riwayat/pesanan', [App\Http\Controllers\Kasir\PesananController::class, 'riwayat'])->name('kasir.riwayat');

    Route::get('/pembayaran', App\Livewire\Pembayaran::class)->name('kasir.pembayaran');
});

Route::prefix('api')->group(function () {
    Route::get('/getPembayaran/{transaksi}', [App\Http\Controllers\ApiController::class, 'getPembayaran'])->name('getPembayaran');
});

require __DIR__ . '/auth.php';
