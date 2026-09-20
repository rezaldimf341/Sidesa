<?php

use App\Http\Controllers\Admin\ApbdesController;
use App\Http\Controllers\Admin\ApbdesDokumentasiController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Landing Page - Sistem Informasi Desa)
|--------------------------------------------------------------------------
*/
Route::get('/',              [HomeController::class, 'index'])->name('home');
Route::get('/profil-desa',   [HomeController::class, 'profil'])->name('profil');
Route::get('/artikel',       [HomeController::class, 'artikel'])->name('artikel.index');
Route::get('/artikel/{slug}', [HomeController::class, 'artikelShow'])->name('artikel.show');
Route::get('/apbdes',        [HomeController::class, 'apbdes'])->name('apbdes');
Route::get('/dokumentasi',   [DokumentasiController::class, 'index'])->name('dokumentasi');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin
|--------------------------------------------------------------------------
*/
Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (khusus login)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Artikel
    Route::resource('artikel', ArtikelController::class)->except(['show']);
    Route::delete('artikel/gambar/{gambar}', [ArtikelController::class, 'destroyGambar'])
        ->name('admin.artikel.gambar.destroy');

    // APBDes
    // PENTING: route dengan path STATIS (import, template, export, hapus-tahun) WAJIB
    // didaftarkan SEBELUM Route::resource('apbdes', ...). Kalau tidak, Laravel menganggap
    // "import"/"export"/"template" sebagai isi parameter {apbdes} milik route resource,
    // sehingga route ini tidak pernah tercapai (404 atau salah controller).
    Route::delete('apbdes-tahun', [ApbdesController::class, 'destroyByTahun'])->name('apbdes.destroyTahun');

    Route::prefix('apbdes')->name('apbdes.')->group(function () {
        Route::post('import', [ApbdesController::class, 'import'])->name('import');

        Route::get('template/excel', [ApbdesController::class, 'downloadTemplateExcel'])->name('template.excel');
        Route::get('template/word',  [ApbdesController::class, 'downloadTemplateWord'])->name('template.word');

        Route::get('export/excel', [ApbdesController::class, 'exportExcel'])->name('export.excel');
        Route::get('export/pdf',   [ApbdesController::class, 'exportPdf'])->name('export.pdf');
    });

    Route::resource('apbdes', ApbdesController::class)
        ->except(['show'])
        ->parameters(['apbdes' => 'apbdes']);

    // Dokumentasi APBDes
    Route::resource('dokumentasi', ApbdesDokumentasiController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['dokumentasi' => 'dokumentasi']);
    Route::delete('dokumentasi/{dokumentasi}/file/{file}', [ApbdesDokumentasiController::class, 'destroyFile'])
        ->name('dokumentasi.file.destroy');

    // Profil Admin
    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil',  [ProfilController::class, 'update'])->name('profil.update');
});