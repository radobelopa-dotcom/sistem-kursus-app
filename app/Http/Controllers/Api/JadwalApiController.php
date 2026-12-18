<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JadwalKelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalApiController extends Controller
{
    public function index(Request $request)
    {
        $jadwal = JadwalKelas::with(['kursus:id,nama_kursus', 'instruktur:id,name'])
            ->denganTerisi()
            ->when($request->filled('kursus_id'), fn ($q) => $q->where('kursus_id', $request->integer('kursus_id')))
            ->latest()
            ->get()
            ->append('sisa_kuota');

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar jadwal kelas berhasil diambil.',
            'data'    => $jadwal,
        ], 200);
    }

    public function show(int $id)
    {
        $jadwal = JadwalKelas::with(['kursus:id,nama_kursus', 'instruktur:id,name'])
            ->denganTerisi()
            ->find($id);

        if (! $jadwal) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Jadwal kelas tidak ditemukan.',
            ], 404);
        }

        $jadwal->append('sisa_kuota');

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail jadwal kelas berhasil diambil.',
            'data'    => $jadwal,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kursus_id'     => ['required', 'integer', 'exists:kursus,id'],
            'instruktur_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'instruktur')],
            'nama_kelas'    => ['required', 'string', 'max:255'],
            'hari'          => ['required', 'string', 'max:50'],
            'jam_mulai'     => ['required', 'date_format:H:i,H:i:s'],
            'jam_selesai'   => ['required', 'date_format:H:i,H:i:s', 'after:jam_mulai'],
            'kuota'         => ['sometimes', 'integer', 'min:1'],
        ]);

        $jadwal = JadwalKelas::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal kelas berhasil dibuat.',
            'data'    => $jadwal,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $jadwal = JadwalKelas::find($id);

        if (! $jadwal) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Jadwal kelas tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'kursus_id'     => ['sometimes', 'integer', 'exists:kursus,id'],
            'instruktur_id' => ['sometimes', 'integer', Rule::exists('users', 'id')->where('role', 'instruktur')],
            'nama_kelas'    => ['sometimes', 'required', 'string', 'max:255'],
            'hari'          => ['sometimes', 'required', 'string', 'max:50'],
            'jam_mulai'     => ['sometimes', 'date_format:H:i,H:i:s'],
            'jam_selesai'   => ['sometimes', 'date_format:H:i,H:i:s'],
            'kuota'         => ['sometimes', 'integer', 'min:1'],
        ]);

        $jadwal->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Jadwal kelas berhasil diperbarui.',
            'data'    => $jadwal->fresh(),
        ], 200);
    }

    public function destroy(int $id)
    {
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