<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalKelas;
use Illuminate\Http\Request;

class JadwalApiController extends Controller
{
    private function isAdminOrPengajar(Request $request): bool
    {
        return in_array($request->user()?->role, ['admin', 'pengajar', 'instruktur'], true);
    }

    public function index(Request $request)
    {
        $query = JadwalKelas::query();

        if ($request->filled('kursus_id')) {
            $query->where('kursus_id', $request->integer('kursus_id'));
        }

        $jadwal = $query->latest()->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar jadwal kelas berhasil diambil.',
            'data'    => $jadwal,
        ], 200);
    }

    public function show(int $id)
    {
        $jadwal = JadwalKelas::find($id);

        if (! $jadwal) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Jadwal kelas tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail jadwal kelas berhasil diambil.',
            'data'    => $jadwal,
        ], 200);
    }

    public function store(Request $request)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat menambah jadwal kelas.',
            ], 403);
        }

        $validated = $request->validate([
            'kursus_id'       => ['required', 'integer', 'exists:kursus,id'],
            'hari'            => ['required', 'string', 'max:50'],
            'jam_mulai'       => ['required', 'string', 'max:20'],
            'jam_selesai'     => ['nullable', 'string', 'max:20'],
            'tanggal_mulai'   => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'kuota'           => ['nullable', 'integer', 'min:1'],
            'nama_kelas'      => ['nullable', 'string', 'max:255'],
        ]);

        $validated['instruktur_id'] = $request->user()->id;

        $jadwal = JadwalKelas::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal kelas berhasil dibuat.',
            'data'    => $jadwal,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat mengubah jadwal kelas.',
            ], 403);
        }

        $jadwal = JadwalKelas::find($id);

        if (! $jadwal) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Jadwal kelas tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'kursus_id'       => ['sometimes', 'integer', 'exists:kursus,id'],
            'tanggal_mulai'   => ['sometimes', 'nullable', 'date'],
            'tanggal_selesai' => ['sometimes', 'nullable', 'date'],
            'kuota'           => ['sometimes', 'nullable', 'integer', 'min:1'],
            'nama_kelas'      => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $jadwal->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal kelas berhasil diperbarui.',
            'data'    => $jadwal->fresh(),
        ], 200);
    }

    public function destroy(Request $request, int $id)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat menghapus jadwal kelas.',
            ], 403);
        }

        $jadwal = JadwalKelas::find($id);

        if (! $jadwal) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Jadwal kelas tidak ditemukan.',
            ], 404);
        }

        $jadwal->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal kelas berhasil dihapus.',
        ], 200);
    }
}
