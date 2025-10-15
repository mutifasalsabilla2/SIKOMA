<?php

use App\Http\Controllers\Superadmin\CustomerController;
use App\Http\Controllers\Superadmin\DashboardController;
use App\Http\Controllers\Superadmin\EdukasiController;
use App\Http\Controllers\Superadmin\GaleriController;
use App\Http\Controllers\Superadmin\KawasanController;
use App\Http\Controllers\Superadmin\LaporanKonservasiController;
use App\Http\Controllers\Superadmin\PenggunaController;
use App\Http\Controllers\Superadmin\PeraturanController;
use App\Http\Controllers\Superadmin\ProgramController;
use App\Http\Controllers\Superadmin\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin', [DashboardController::class, 'index'])->name('superadmin');

    Route::resource('/superadmin/galeri', GaleriController::class)->names('superadmin.galeri');
    Route::resource('/superadmin/customer', CustomerController::class)->names('superadmin.customer');
    Route::resource('/superadmin/pengguna', PenggunaController::class)->names('superadmin.pengguna');
    Route::resource('/superadmin/program', ProgramController::class)->names('superadmin.program');
    Route::resource('/superadmin/edukasi', EdukasiController::class)->names('superadmin.edukasi');
    Route::resource('/superadmin/kawasan', KawasanController::class)->names('superadmin.kawasan');
    Route::resource('/superadmin/peraturan', PeraturanController::class)->names('superadmin.peraturan');

    Route::resource('/superadmin/laporanKonservasi', LaporanKonservasiController::class)->names('superadmin.laporanKonservasi');
    Route::get('/superadmin/laporanKonservasi/setujui/{id}', [LaporanKonservasiController::class, 'setujui'])->name('superadmin.laporanKonservasi.setujui');
    Route::get('/superadmin/laporanKonservasi/tolak/{id}', [LaporanKonservasiController::class, 'tolak'])->name('superadmin.laporanKonservasi.tolak');

    Route::get('/superadmin/website', [WebsiteController::class, 'index'])->name('superadmin.website');
    Route::put('/superadmin/website/update', [WebsiteController::class, 'update'])->name('superadmin.website.update');
});
