<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function updateStatus(Request $request, int $id)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat mengubah status pendaftaran.',
            ], 403);
        }

        $pendaftaran = Pendaftaran::find($id);

        if (! $pendaftaran) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data pendaftaran tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'max:50'],
        ]);

        $pendaftaran->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Status pendaftaran berhasil diperbarui.',
            'data'    => $pendaftaran->fresh(),
        ], 200);
    }

    public function bayar(Request $request, int $id)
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

        $validated = $request->validate([
            'jumlah_bayar'      => ['required', 'numeric', 'min:0'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'status_pembayaran' => ['nullable', 'string', 'max:50'],
            'tanggal_bayar'     => ['nullable', 'date'],
        ]);

        $pembayaran = DB::transaction(function () use ($request, $pendaftaran, $validated) {
            $statusBayar = $validated['status_pembayaran'] ?? 'lunas';

            $record = Pembayaran::create([
                'pendaftaran_id'    => $pendaftaran->id,
                'jumlah_bayar'      => $validated['jumlah_bayar'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => $statusBayar,
                'tanggal_bayar'     => $validated['tanggal_bayar'] ?? now()->toDateString(),
                'dicatat_oleh'      => $request->user()->id,
            ]);

            if (in_array(strtolower($statusBayar), ['lunas', 'paid', 'berhasil', 'dikonfirmasi'], true)) {
                $pendaftaran->update(['status' => 'dikonfirmasi']);
            }

            return $record;
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Pembayaran berhasil dicatat.',
            'data'    => [
                'pendaftaran' => $pendaftaran->fresh(),
                'pembayaran'  => $pembayaran,
            ],
        ], 201);
    }
}
