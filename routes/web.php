
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginPemilihController;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HasilVotingController;

// Halaman login pemilih
Route::get('/', [LoginPemilihController::class, 'index'])
    ->name('pemilih.login');

// Proses login PIN
Route::post('/login-pemilih', [LoginPemilihController::class, 'login'])
    ->name('pemilih.login.proses');

// Halaman daftar calon
Route::get('/pemilihan', [VotingController::class, 'index'])
    ->name('pemilih.calon');

// Proses memilih calon dan menampilkan konfirmasi
Route::post('/konfirmasi', [VotingController::class, 'konfirmasi'])
    ->name('pemilih.konfirmasi');

// Proses menyimpan suara
Route::post('/simpan-suara', [VotingController::class, 'simpan'])
    ->name('pemilih.simpan');

// Halaman suara berhasil direkam
Route::get('/sukses', function () {
    return view('pemilih.sukses');
})->name('pemilih.sukses');

// LOGIN ADMIN
Route::get('/admin', [LoginAdminController::class, 'index'])
    ->name('admin.login');

Route::post('/admin/login', [LoginAdminController::class, 'login'])
    ->name('admin.login.proses');

// DASHBOARD ADMIN
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->name('admin.dashboard');

//DATA PEMILIH
    Route::get('/admin/pemilih', [AdminController::class, 'dataPemilih'])
    ->name('admin.pemilih');

    //DATA CALON
Route::get('/admin/calon', [AdminController::class, 'dataCalon'])
    ->name('admin.calon');
// HASIL VOTING
Route::get('/admin/hasil', [HasilVotingController::class, 'index'])
    ->name('admin.hasil');

// LOGOUT ADMIN
Route::post('/admin/logout', [LoginAdminController::class, 'logout'])
    ->name('admin.logout');
