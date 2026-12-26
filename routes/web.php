<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalKelasController;
use App\Http\Controllers\KategoriKursusController;
use App\Http\Controllers\KursusController;
use App\Http\Controllers\InstrukturController;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::middleware('role:peserta')->group(function () {
        Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('/pendaftaran-saya', fn () => view('pendaftaran.saya'))->name('pendaftaran-saya.index');
    });
    
    Route::middleware('role:instruktur')->prefix('instruktur')->name('instruktur.')->group(function () {
        Route::get('/kelas', [InstrukturController::class, 'kelasSaya'])->name('kelas.index');
    });
    
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pendaftaran/{pendaftaran}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::resource('jadwal', JadwalKelasController::class)->except('show');
        Route::resource('kursus', KursusController::class)->parameters(['kursus' => 'kursus'])->except('show');
        Route::resource('kategori', KategoriKursusController::class)->except('show');
    });
});