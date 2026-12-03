<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kursus;
use Illuminate\Http\Request;

class KursusApiController extends Controller
{
    private function isAdminOrPengajar(Request $request): bool
    {
        return in_array($request->user()?->role, ['admin', 'pengajar', 'instruktur'], true);
    }

    public function index(Request $request)
    {
        $query = Kursus::query();

        if ($request->filled('kategori_kursus_id')) {
            $query->where('kategori_kursus_id', $request->integer('kategori_kursus_id'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_kursus', 'like', "%{$search}%")
                ->orWhere('judul', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $kursus = $query->latest()->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar kursus berhasil diambil.',
            'data'    => $kursus,
        ], 200);
    }

    public function show(int $id)
    {
        $kursus = Kursus::find($id);

        if (! $kursus) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kursus tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Detail kursus berhasil diambil.',
            'data'    => $kursus,
        ], 200);
    }

    public function store(Request $request)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat menambah kursus.',
            ], 403);
        }

        $validated = $request->validate([
            'kategori_kursus_id' => ['nullable', 'integer', 'exists:kategori_kursus,id'],
            'nama_kursus'        => ['nullable', 'string', 'max:255'],
            'judul'              => ['nullable', 'string', 'max:255'],
            'deskripsi'          => ['nullable', 'string'],
            'harga'              => ['nullable', 'numeric', 'min:0'],
        ]);

        if (empty($validated['nama_kursus']) && empty($validated['judul'])) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Field nama_kursus atau judul wajib diisi.',
            ], 422);
        }

        $kursus = Kursus::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kursus berhasil dibuat.',
            'data'    => $kursus,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat mengubah kursus.',
            ], 403);
        }

        $kursus = Kursus::find($id);

        if (! $kursus) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kursus tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'kategori_kursus_id' => ['sometimes', 'nullable', 'integer', 'exists:kategori_kursus,id'],
            'nama_kursus'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'judul'              => ['sometimes', 'nullable', 'string', 'max:255'],
            'deskripsi'          => ['sometimes', 'nullable', 'string'],
            'harga'              => ['sometimes', 'nullable', 'numeric', 'min:0'],
        ]);

        $kursus->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kursus berhasil diperbarui.',
            'data'    => $kursus->fresh(),
        ], 200);
    }

    public function destroy(Request $request, int $id)
    {
        if (! $this->isAdminOrPengajar($request)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Akses ditolak. Hanya admin atau pengajar yang dapat menghapus kursus.',
            ], 403);
        }

        $kursus = Kursus::find($id);

        if (! $kursus) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kursus tidak ditemukan.',
            ], 404);
        }

        $kursus->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kursus berhasil dihapus.',
        ], 200);
    }
}
