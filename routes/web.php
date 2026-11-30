<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Member\TempController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\BookingController;
use App\Http\Controllers\Admin\LaporanController;   // FITUR TAMBAHAN
use App\Http\Controllers\Member\KatalogController;  // FITUR TAMBAHAN

/*
|--------------------------------------------------------------------------
| Halaman Katalog (Pengunjung & Member)
|--------------------------------------------------------------------------
*/
Route::get('/', [MemberController::class, 'index'])->name('member.index')->middleware('isMember');
Route::get('detail-buku/{buku}', [MemberController::class, 'detailBuku'])->name('member.detailBuku')->middleware('isMember');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register-member', [AuthController::class, 'registerMember'])->name('registerMember');
    Route::post('/login-member', [AuthController::class, 'loginMember'])->name('loginMember');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [DashboardController::class, 'tampilProfil'])->name('profil');
        Route::put('/profil', [DashboardController::class, 'updateProfil']);
        Route::get('/ganti-password', [DashboardController::class, 'tampilGantiPassword'])->name('ganti-password');
        // PERBAIKAN: nama rute 'ganti-password' dobel (GET & POST), cukup GET yang diberi nama
        Route::post('/ganti-password', [DashboardController::class, 'updateGantiPassword']);
    });
});

Route::prefix('admin/master')->name('admin.master.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('buku', BukuController::class);
    Route::resource('user', UserController::class);
    Route::put('user/reset-password/{user}', [UserController::class, 'resetPassword'])->name('user.resetPassword');
});

Route::prefix('admin/transaksi')->name('admin.transaksi.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::resource('booking', BookingController::class);
    Route::resource('peminjaman', PinjamController::class);
    Route::get('pengembalian', [PinjamController::class, 'pengembalian_index'])->name('peminjaman.pengembalian');
    Route::get('transaksi/peminjaman/data', [PinjamController::class, 'getData'])->name('peminjaman.data');
    Route::get('export-pdf-pinjam', [PinjamController::class, 'exportPdfPinjam'])->name('pinjam.exportPdfPinjam');
    Route::get('export-excel-pinjam', [PinjamController::class, 'exportExcelPinjam'])->name('pinjam.exportExcelPinjam');
    Route::put('pinjam/kembalikanBuku/{no_pinjam}/{id_buku}', [PinjamController::class, 'kembalikanBuku'])->name('pinjam.kembalikanBuku');
});

/*
|--------------------------------------------------------------------------
| Member
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'isMember'])->group(function () {
    Route::prefix('member')->name('member.')->group(function () {
        Route::get('/profil', [MemberController::class, 'tampilProfil'])->name('profil');
        Route::put('/profil', [MemberController::class, 'updateProfil']);
        Route::get('/ganti-password', [MemberController::class, 'tampilGantiPassword'])->name('ganti-password');
        // PERBAIKAN: nama rute 'ganti-password' dobel (GET & PUT), cukup GET yang diberi nama
        Route::put('/ganti-password', [MemberController::class, 'updateGantiPassword']);

        Route::post('tambah-ke-keranjang', [TempController::class, 'tambahKeranjang'])->name('tambahKeranjang');
        // PERBAIKAN: rute data-keranjang di modul tertulis 2 kali, cukup 1
        Route::get('data-keranjang/{user}', [TempController::class, 'dataKeranjang'])->name('dataKeranjang');
        Route::delete('hapus-keranjang/{buku}/{user}', [TempController::class, 'hapusKeranjang'])->name('hapusKeranjang');
        Route::post('simpan-booking', [TempController::class, 'simpanBooking'])->name('simpanBooking');
        Route::get('booking-pdf/{user}', [BookingController::class, 'bookingPdf'])->name('bookingPdf');
        Route::get('data-booking/{user}', [BookingController::class, 'dataBooking'])->name('dataBooking');
        Route::get('sedang-pinjam/{user}', [PinjamController::class, 'sedangPinjam'])->name('sedangPinjam');
        Route::get('riwayat-pinjam/{user}', [PinjamController::class, 'riwayatPinjam'])->name('riwayatPinjam');
    });
});

/*
|--------------------------------------------------------------------------
| FITUR TAMBAHAN
|--------------------------------------------------------------------------
*/
// Pencarian & filter katalog (pengunjung & member)
Route::get('katalog', [KatalogController::class, 'cari'])->name('member.katalog')->middleware('isMember');

// Kartu anggota milik member yang login
Route::get('member/kartu-anggota', [KatalogController::class, 'kartuSaya'])->name('member.kartuAnggota')->middleware(['auth', 'isMember']);

// Laporan sirkulasi & denda + cetak kartu anggota (admin)
Route::prefix('admin/laporan')->name('admin.laporan.')->middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('index');
    Route::get('pdf', [LaporanController::class, 'pdf'])->name('pdf');
    Route::get('kartu-anggota/{user}', [LaporanController::class, 'kartuAnggota'])->name('kartuAnggota');
});
