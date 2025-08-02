<?php

use App\Http\Controllers\AuthstaffController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\staffController;
use App\Http\Controllers\LokasiKantorController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::group([
    'prefix' => 'login-staff',
    'middleware' => ['guest', 'login-staff'],
], function () {
    Route::get('/', [AuthstaffController::class, 'create'])->name('login.view');
    Route::post('/', [AuthstaffController::class, 'store'])->name('login.auth');
});

Route::group([
    'prefix' => 'staff',
    'middleware' => ['staff'],
], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('staff.dashboard');
    Route::post('/logout', [AuthstaffController::class, 'destroy'])->name('logout.auth');

    Route::group([
        'prefix' => 'presensi',
    ], function () {
        Route::get('/', [PresensiController::class, 'index'])->name('staff.presensi');
        Route::post('/', [PresensiController::class, 'store'])->name('staff.presensi.store');

        Route::group([
            'prefix' => 'history',
        ], function () {
            Route::get('/', [PresensiController::class, 'history'])->name('staff.history');
            Route::post('/search-history', [PresensiController::class, 'searchHistory'])->name('staff.history.search');
        });

        Route::group([
            'prefix' => 'izin',
        ], function () {
            Route::get('/', [PresensiController::class, 'pengajuanPresensi'])->name('staff.izin');
            Route::get('/pengajuan-presensi', [PresensiController::class, 'pengajuanPresensiCreate'])->name('staff.izin.create');
            Route::post('/pengajuan-presensi', [PresensiController::class, 'pengajuanPresensiStore'])->name('staff.izin.store');
            Route::post('/search-history', [PresensiController::class, 'searchPengajuanHistory'])->name('staff.izin.search');
        });
    });

    Route::group([
        'prefix' => 'profile',
    ], function () {
        Route::get('/', [staffController::class, 'index'])->name('staff.profile');
        Route::post('/update', [staffController::class, 'update'])->name('staff.profile.update');
    });
});

Route::group([
    'prefix' => 'admin',
    'middleware' => ['auth'],
], function () {
    Route::get('/dashboard', [DashboardController::class, 'indexAdmin'])->name('admin.dashboard');

    Route::get('/staff', [staffController::class, 'indexAdmin'])->name('admin.staff');
    Route::post('/staff/tambah', [staffController::class, 'store'])->name('admin.staff.store');
    Route::get('/staff/perbarui', [staffController::class, 'edit'])->name('admin.staff.edit');
    Route::post('/staff/perbarui', [staffController::class, 'updateAdmin'])->name('admin.staff.update');
    Route::post('/staff/hapus', [staffController::class, 'delete'])->name('admin.staff.delete');

    Route::get('/departemen', [DepartemenController::class, 'index'])->name('admin.departemen');
    Route::post('/departemen/tambah', [DepartemenController::class, 'store'])->name('admin.departemen.store');
    Route::get('/departemen/perbarui', [DepartemenController::class, 'edit'])->name('admin.departemen.edit');
    Route::post('/departemen/perbarui', [DepartemenController::class, 'update'])->name('admin.departemen.update');
    Route::post('/departemen/hapus', [DepartemenController::class, 'delete'])->name('admin.departemen.delete');

    Route::get('/monitoring-presensi', [PresensiController::class, 'monitoringPresensi'])->name('admin.monitoring-presensi');
    Route::post('/monitoring-presensi', [PresensiController::class, 'viewLokasi'])->name('admin.monitoring-presensi.lokasi');

    Route::get('/laporan/presensi', [PresensiController::class, 'laporan'])->name('admin.laporan.presensi');
    Route::post('/laporan/presensi/staff', [PresensiController::class, 'laporanPresensistaff'])->name('admin.laporan.presensi.staff');
    Route::post('/laporan/presensi/semua-staff', [PresensiController::class, 'laporanPresensiSemuastaff'])->name('admin.laporan.presensi.semua-staff');

    Route::get('/lokasi', [LokasiKantorController::class, 'index'])->name('admin.lokasi-kantor');
    Route::post('/lokasi/tambah', [LokasiKantorController::class, 'store'])->name('admin.lokasi-kantor.store');
    Route::get('/lokasi/perbarui', [LokasiKantorController::class, 'edit'])->name('admin.lokasi-kantor.edit');
    Route::post('/lokasi/perbarui', [LokasiKantorController::class, 'update'])->name('admin.lokasi-kantor.update');
    Route::post('/lokasi/hapus', [LokasiKantorController::class, 'delete'])->name('admin.lokasi-kantor.delete');

    Route::get('/administrasi-presensi', [PresensiController::class, 'indexAdmin'])->name('admin.administrasi-presensi');
    Route::post('/administrasi-presensi/status', [PresensiController::class, 'persetujuanPresensi'])->name('admin.administrasi-presensi.persetujuan');
});

require __DIR__.'/auth.php';
