<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AturanBisnisException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePembayaranRequest;
use App\Http\Requests\StorePendaftaranRequest;
use App\Models\JadwalKelas;
use App\Models\Pendaftaran;
use App\Services\PendaftaranService;
use Illuminate\Http\Request;

class PendaftaranApiController extends Controller
{
    /**
     * Query dasar yang sudah dibatasi menurut role pengguna.
     * Peserta: miliknya. Instruktur: pendaftar di kelas yang diampunya. Admin: semua.
     */
    private function kueriSesuaiRole(Request $request)
    {
        $user = $request->user();
        $query = Pendaftaran::with(['user:id,name', 'jadwalKelas.kursus', 'pembayaran']);

        if ($user->role === 'peserta') {
            return $query->where('user_id', $user->id);
        }

        if ($user->role === 'instruktur') {
            return $query->whereHas('jadwalKelas', fn ($q) => $q->where('instruktur_id', $user->id));
        }

        return $query;
    }

    public function index(Request $request)
    {
        $data = $this->kueriSesuaiRole($request)
            ->when(
                $request->user()->role === 'admin' && $request->filled('user_id'),
                fn ($q) => $q->where('user_id', $request->integer('user_id'))
            )
            ->latest()
            ->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar pendaftaran berhasil diambil.',
            'data'    => $data,
        ], 200);
    }

    public function show(Request $request, int $id)
    {
        $pendaftaran = $this->kueriSesuaiRole($request)->find($id);

        if (! $pendaftaran) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pendaftaran tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pendaftaran berhasil diambil.',
            'data'    => $pendaftaran,
        ], 200);
    }

    public function store(StorePendaftaranRequest $request)
    {
        $jadwal = JadwalKelas::findOrFail($request->jadwal_kelas_id);

        if ($jadwal->kuotaPenuh()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kuota kelas sudah penuh.',
            ], 409);
        }

        $pendaftaran = Pendaftaran::create([
            'user_id'         => $request->user()->id,
            'jadwal_kelas_id' => $jadwal->id,
            'tanggal_daftar'  => now()->toDateString(),
            'status'          => Pendaftaran::STATUS_MENUNGGU,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Pendaftaran berhasil dibuat.',
            'data'    => $pendaftaran,
        ], 201);
    }

    public function bayar(StorePembayaranRequest $request, int $id, PendaftaranService $service)
    {
        $pendaftaran = Pendaftaran::find($id);

        if (! $pendaftaran) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pendaftaran tidak ditemukan.',
            ], 404);
        }

        try {
            $service->verifikasiPembayaran(
                $pendaftaran,
                (float) $request->jumlah_bayar,
                $request->metode_pembayaran,
                $request->user()
            );
        } catch (AturanBisnisException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], $e->getCode());
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Pembayaran dicatat, pendaftaran terverifikasi.',
            'data'    => $pendaftaran->fresh()->load('pembayaran'),
        ], 201);
    }
}