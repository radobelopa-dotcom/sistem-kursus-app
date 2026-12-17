<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kursus;
use Illuminate\Http\Request;

class KursusApiController extends Controller
{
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
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar kursus berhasil diambil.',
            'data'    => $query->latest()->get(),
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
        $validated = $request->validate([
            'nama_kursus'        => ['required', 'string', 'max:255'],
            'deskripsi'          => ['nullable', 'string'],
            'harga'              => ['sometimes', 'numeric', 'min:0'],
            'durasi_minggu'      => ['sometimes', 'integer', 'min:1'],
            'status'             => ['sometimes', 'string', 'max:50'],
            'kategori_kursus_id' => ['nullable', 'integer', 'exists:kategori_kursus,id'],
        ]);

        $kursus = Kursus::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kursus berhasil dibuat.',
            'data'    => $kursus,
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $kursus = Kursus::find($id);

        if (! $kursus) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kursus tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'nama_kursus'        => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi'          => ['sometimes', 'nullable', 'string'],
            'harga'              => ['sometimes', 'numeric', 'min:0'],
            'durasi_minggu'      => ['sometimes', 'integer', 'min:1'],
            'status'             => ['sometimes', 'string', 'max:50'],
            'kategori_kursus_id' => ['sometimes', 'nullable', 'integer', 'exists:kategori_kursus,id'],
        ]);

        $kursus->update($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Kursus berhasil diperbarui.',
            'data'    => $kursus->fresh(),
        ], 200);
    }

    public function destroy(int $id)
    {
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