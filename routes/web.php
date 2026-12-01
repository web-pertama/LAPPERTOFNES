
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AktivasiController;
use App\Http\Controllers\LaporanController;

// Halaman utama
Route::get('/', function () {
    return redirect('/aktivasi');
});

// Aktivasi siswa
Route::get('/aktivasi', [AktivasiController::class, 'index']);
Route::post('/aktivasi', [AktivasiController::class, 'store']);

// Dashboard dan seluruh fitur siswa
Route::middleware('aktivasi')->group(function () {

    Route::get('/siswa', [AktivasiController::class, 'dashboard']);

    Route::get('/siswa/buat-laporan', [LaporanController::class, 'create']);
    Route::post('/siswa/buat-laporan', [LaporanController::class, 'store']);

    Route::get('/siswa/laporan', [LaporanController::class, 'index']);
    Route::get('/siswa/laporan/{id}', [LaporanController::class, 'detail']);

    Route::post('/siswa/laporan/{id}/pesan', [LaporanController::class, 'kirimPesan']);
    Route::delete('/siswa/laporan/{id}/pesan/{pesan}', [LaporanController::class, 'hapusPesan']);
    Route::post('/siswa/laporan/{id}/pesan/{pesan}/undo', [LaporanController::class, 'undoHapusPesan']);

    Route::post('/siswa/logout', [AktivasiController::class, 'logout'])
        ->name('siswa.logout');

    Route::post('/kirim-aspirasi', [AspirasiController::class, 'store']);
});

// Login wali kelas
Route::get('/admin', [LoginAdminController::class, 'index']);
Route::post('/admin/login', [LoginAdminController::class, 'login']);

// Halaman khusus wali kelas
Route::middleware('admin')->prefix('admin')->group(function () {

    Route::post('/logout', [LoginAdminController::class, 'logout']);

    Route::post('/heartbeat', [AdminController::class, 'heartbeat']);

    // Pengelolaan token perangkat
    Route::get('/token', [AdminController::class, 'token'])
        ->name('admin.token');

    Route::post('/token/buat', [AdminController::class, 'buatToken'])
        ->name('admin.token.buat');

    Route::post('/token/{tokenHash}/cabut', [AdminController::class, 'cabutToken'])
        ->name('admin.token.cabut');

    Route::post('/token/{tokenHash}/lihat', [AdminController::class, 'lihatToken'])
        ->name('admin.token.lihat');

    // Dashboard wali kelas
    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    Route::get('/laporan', [AdminController::class, 'laporan']);
    Route::get('/laporan/anonim', [AdminController::class, 'laporanAnonim']);
    Route::get('/laporan/identitas', [AdminController::class, 'laporanIdentitas']);

    // ==================================
    // ARSIP PERCAKAPAN
    // ==================================

    Route::get('/arsip', [AdminController::class, 'arsip'])
        ->name('admin.arsip');

    Route::post('/laporan/{id}/arsipkan', [AdminController::class, 'arsipkanLaporan'])
        ->name('admin.laporan.arsipkan');

    Route::post('/laporan/{id}/buka-arsip', [AdminController::class, 'bukaArsip'])
        ->name('admin.laporan.buka-arsip');

    // Detail laporan
    Route::get('/laporan/{id}', [AdminController::class, 'detail']);

    // Balasan wali kelas
    Route::post('/laporan/{id}/pesan', [AdminController::class, 'balasPesan']);

    // Prioritas khusus
    Route::put('/laporan/{id}/prioritas', [AdminController::class, 'updatePrioritas']);
});
