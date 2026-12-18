<?php

use App\Http\Controllers\Admin\JenisAlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PemesananController;
use App\Http\Middleware\PastikanAdmin;
use App\Models\JenisAlat;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransController;

Route::get('/', function () {
    $alat = JenisAlat::orderBy('id_jenis_alat')->limit(4)->get();

    return view('beranda', compact('alat'));
})->name('beranda');

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/reset-rentang', [KatalogController::class, 'resetRentang'])->name('katalog.reset');
Route::get('/katalog/{jenisAlat}', [KatalogController::class, 'show'])->name('katalog.show');
Route::post('/midtrans/notifikasi', [MidtransController::class, 'notifikasi'])->name('midtrans.notifikasi');
Route::post('/pemesanan', [PemesananController::class, 'bayar'])->name('pemesanan.bayar');
Route::get('/pemesanan/{pesanan}/bayar', [PemesananController::class, 'formBayar'])->name('pemesanan.bayar.form');
Route::get('/pemesanan/{pesanan}/selesai', [PemesananController::class, 'selesai'])->name('pemesanan.selesai');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registrasi', [AuthController::class, 'formRegistrasi'])->name('registrasi');
    Route::post('/registrasi', [AuthController::class, 'registrasi']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
    Route::post('/keranjang', [PemesananController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{jenisAlat}', [PemesananController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/{jenisAlat}', [PemesananController::class, 'hapus'])->name('keranjang.hapus');
});

Route::middleware(['auth', PastikanAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::resource('jenis-alat', JenisAlatController::class)
            ->parameters(['jenis-alat' => 'jenisAlat'])
            ->except(['show']);
    });