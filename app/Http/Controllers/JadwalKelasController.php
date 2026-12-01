<?php

namespace App\Http\Controllers;

use App\Http\Requests\JadwalKelasRequest;
use App\Models\JadwalKelas;
use App\Models\Kursus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JadwalKelasController extends Controller
{
    public function index(): View
    {
        $jadwals = JadwalKelas::with(['kursus', 'instruktur'])->latest()->get();

        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(JadwalKelasRequest $request): RedirectResponse
    {
        JadwalKelas::create($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kelas berhasil ditambahkan.');
    }

    public function edit(JadwalKelas $jadwal): View
    {
        return $this->form($jadwal);
    }

    public function update(JadwalKelasRequest $request, JadwalKelas $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kelas berhasil diperbarui.');
    }

    public function destroy(JadwalKelas $jadwal): RedirectResponse
    {
        if ($jadwal->pendaftarans()->exists()) {
            return back()->withErrors([
                'jadwal' => 'Jadwal tidak dapat dihapus karena sudah memiliki pendaftaran.',
            ]);
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kelas berhasil dihapus.');
    }

    private function form(?JadwalKelas $jadwal): View
    {
        return view('admin.jadwal.form', [
            'jadwal'      => $jadwal,
            'kursuses'    => Kursus::all(),
            'instrukturs' => User::where('role', 'instruktur')->get(),
        ]);
    }
}