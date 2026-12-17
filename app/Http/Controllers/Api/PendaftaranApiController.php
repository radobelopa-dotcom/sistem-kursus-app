<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Exceptions\AturanBisnisException;
use App\Http\Requests\StorePembayaranRequest;
use App\Services\PendaftaranService;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranApiController extends Controller
{
    private function isAdminOrPengajar(Request $request): bool
    {
        return in_array($request->user()?->role, ['admin', 'pengajar', 'instruktur'], true);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Pendaftaran::query();

        if (! $this->isAdminOrPengajar($request)) {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        $data = $query->latest()->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar pendaftaran berhasil diambil.',
            'data'    => $data,
        ], 200);
    }

    public function show(Request $request, int $id)
    {
        $pendaftaran = Pendaftaran::find($id);

        if (! $pendaftaran) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pendaftaran tidak ditemukan.',
            ], 404);
        }

        if (! $this->isAdminOrPengajar($request) && (int) $pendaftaran->user_id !== (int) $request->user()->id) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak.',
            ], 403);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail pendaftaran berhasil diambil.',
            'data'    => $pendaftaran,
        ], 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'jadwal_kelas_id' => ['required', 'integer', 'exists:jadwal_kelas,id'],
            'user_id'         => ['nullable', 'integer', 'exists:users,id'],
            'tanggal_daftar'  => ['nullable', 'date'],
        ]);

        $targetUserId = ($this->isAdminOrPengajar($request) && ! empty($validated['user_id']))
            ? (int) $validated['user_id']
            : (int) $user->id;

        $sudahTerdaftar = Pendaftaran::where('user_id', $targetUserId)
            ->where('jadwal_kelas_id', $validated['jadwal_kelas_id'])
            ->exists();

        if ($sudahTerdaftar) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User sudah terdaftar pada jadwal kelas ini.',
            ], 422);
        }

        $pendaftaran = Pendaftaran::create([
            'user_id'         => $targetUserId,
            'jadwal_kelas_id' => $validated['jadwal_kelas_id'],
            'tanggal_daftar'  => $validated['tanggal_daftar'] ?? now()->toDateString(),
            'status'          => 'menunggu',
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
