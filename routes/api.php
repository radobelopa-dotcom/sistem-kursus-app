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
Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    // Baca: semua pengguna yang login
    Route::get('/kursus', [KursusApiController::class, 'index']);
    Route::get('/kursus/{id}', [KursusApiController::class, 'show']);
    Route::get('/jadwal', [JadwalApiController::class, 'index']);
    Route::get('/jadwal/{id}', [JadwalApiController::class, 'show']);

    // Pendaftaran: baca, dibatasi menurut role di controller
    Route::get('/pendaftaran', [PendaftaranApiController::class, 'index']);
    Route::get('/pendaftaran/{id}', [PendaftaranApiController::class, 'show']);
    
    // Hanya peserta yang mendaftar
    Route::middleware('role:peserta')->group(function () {
        Route::post('/pendaftaran', [PendaftaranApiController::class, 'store']);
    });

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::post('/kursus', [KursusApiController::class, 'store']);
        Route::put('/kursus/{id}', [KursusApiController::class, 'update']);
        Route::delete('/kursus/{id}', [KursusApiController::class, 'destroy']);

        Route::post('/jadwal', [JadwalApiController::class, 'store']);
        Route::put('/jadwal/{id}', [JadwalApiController::class, 'update']);
        Route::delete('/jadwal/{id}', [JadwalApiController::class, 'destroy']);

        
        Route::post('/pendaftaran/{id}/bayar', [PendaftaranApiController::class, 'bayar']);
    });
});