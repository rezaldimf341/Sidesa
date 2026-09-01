<?php

use App\Http\Controllers\Admin\ApbdesController;
use App\Http\Controllers\Admin\ApbdesDokumentasiController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Landing Page - Sistem Informasi Desa)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil-desa', [HomeController::class, 'profil'])->name('profil');
Route::get('/artikel', [HomeController::class, 'artikel'])->name('artikel.index');
Route::get('/artikel/{slug}', [HomeController::class, 'artikelShow'])->name('artikel.show');
Route::get('/apbdes', [HomeController::class, 'apbdes'])->name('apbdes');
Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (khusus login)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('artikel', ArtikelController::class)->except(['show']);
    // routes/web.php, di dalam grup admin/prefix yang sudah ada
    Route::delete('artikel/gambar/{gambar}', [ArtikelController::class, 'destroyGambar'])
    ->name('admin.artikel.gambar.destroy');

    // PENTING: Semua route APBDes dengan path STATIS (import, export, hapus-tahun)
    // WAJIB didaftarkan SEBELUM Route::resource('apbdes', ...) di bawah.
    // Kalau tidak, Laravel akan menganggap "export"/"import" sebagai isi dari
    // parameter {apbdes} milik route resource show/edit/update/destroy,
    // sehingga route ini tidak akan pernah tercapai (404 atau salah controller).

    Route::post('apbdes/import', [ApbdesController::class, 'import'])->name('apbdes.import');
    Route::delete('apbdes-tahun', [ApbdesController::class, 'destroyByTahun'])->name('apbdes.destroyTahun');

    // TAMBAHKAN BARIS INI: route ekspor Excel & PDF
    Route::get('apbdes/export/excel', [ApbdesController::class, 'exportExcel'])->name('apbdes.export.excel');
    Route::get('apbdes/export/pdf', [ApbdesController::class, 'exportPdf'])->name('apbdes.export.pdf');

    Route::resource('apbdes', ApbdesController::class)->except(['show'])
        ->parameters(['apbdes' => 'apbdes']);

    Route::get('dokumentasi', [ApbdesDokumentasiController::class, 'index'])->name('dokumentasi.index');
    Route::get('dokumentasi/create', [ApbdesDokumentasiController::class, 'create'])->name('dokumentasi.create');
    Route::post('dokumentasi', [ApbdesDokumentasiController::class, 'store'])->name('dokumentasi.store');
    Route::delete('dokumentasi/{dokumentasi}', [ApbdesDokumentasiController::class, 'destroy'])->name('dokumentasi.destroy');
    Route::delete('dokumentasi/{dokumentasi}/file/{file}', [ApbdesDokumentasiController::class, 'destroyFile'])->name('dokumentasi.file.destroy');

    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
});