<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\CetakLaporanController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RiwayatPinjamController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Auth::routes(['verify' => true]);

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index']);

    Route::resource('kategori', KategoriController::class);

    Route::resource('buku', BukuController::class);

    Route::resource('ebook', EbookController::class);

    Route::resource('anggota', AnggotaController::class);

    Route::resource('admin', adminController::class);

    Route::resource('profile', ProfileController::class)->only('index', 'update', 'edit');

    Route::resource('peminjaman', RiwayatPinjamController::class);

    Route::get('/cetaklaporan', CetakLaporanController::class);

    Route::post('/cetak-pdf-tanggal', [CetakLaporanController::class, 'cetakLaporanTanggal'])->name('cetak.dariTanggal');

    Route::post('/cetak-pdf-bulan', [CetakLaporanController::class, 'cetakLaporanBulan'])->name('cetak.dariBulan');

    Route::post('/cetak-pdf-minggu', [CetakLaporanController::class, 'cetakLaporanMinggu'])->name('cetak.dariMinggu');

    Route::post('/review-laporan', [CetakLaporanController::class, 'reviewPDF'])->name('review.report');

    Route::get('/pengembalian', [PengembalianController::class, 'index']);

    Route::post('/pengembalian', [PengembalianController::class, 'pengembalian']);

    Route::get('/download-ebook/{id}', [EbookController::class, 'downloadEbook'])->name('download.pdf');

    Route::get('/test-email', [RiwayatPinjamController::class, 'testEmail']);
});
