<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\JadwalApiController;
use App\Http\Controllers\Api\KursusApiController;
use App\Http\Controllers\Api\PendaftaranApiController;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
// 1. Auth (publik & terproteksi token)
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    // 2. Kursus (baca publik atau login; ubah/hapus khusus admin/pengajar)
    Route::get('/kursus', [KursusApiController::class, 'index']);
    Route::get('/kursus/{id}', [KursusApiController::class, 'show']);
    Route::post('/kursus', [KursusApiController::class, 'store']);
    Route::put('/kursus/{id}', [KursusApiController::class, 'update']);
    Route::delete('/kursus/{id}', [KursusApiController::class, 'destroy']);

    // 3. Jadwal Kelas
    Route::get('/jadwal', [JadwalApiController::class, 'index']);
    Route::get('/jadwal/{id}', [JadwalApiController::class, 'show']);
    Route::post('/jadwal', [JadwalApiController::class, 'store']);
    Route::put('/jadwal/{id}', [JadwalApiController::class, 'update']);
    Route::delete('/jadwal/{id}', [JadwalApiController::class, 'destroy']);

    // 4. Pendaftaran & Pembayaran
    Route::get('/pendaftaran', [PendaftaranApiController::class, 'index']);
    Route::get('/pendaftaran/{id}', [PendaftaranApiController::class, 'show']);
    Route::post('/pendaftaran', [PendaftaranApiController::class, 'store']);
    Route::patch('/pendaftaran/{id}/status', [PendaftaranApiController::class, 'updateStatus']);
    Route::post('/pendaftaran/{id}/bayar', [PendaftaranApiController::class, 'bayar']);
});