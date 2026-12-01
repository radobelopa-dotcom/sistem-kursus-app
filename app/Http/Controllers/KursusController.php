<?php

namespace App\Http\Controllers;

use App\Http\Requests\KursusRequest;
use App\Models\KategoriKursus;
use App\Models\Kursus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KursusController extends Controller
{
    public function index(): View
    {
        $kursuses = Kursus::with('kategoriKursus')->latest()->get();

        return view('admin.kursus.index', compact('kursuses'));
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(KursusRequest $request): RedirectResponse
    {
        Kursus::create($request->validated());

        return redirect()->route('admin.kursus.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function edit(Kursus $kursus): View
    {
        return $this->form($kursus);
    }

    public function update(KursusRequest $request, Kursus $kursus): RedirectResponse
    {
        $kursus->update($request->validated());

        return redirect()->route('admin.kursus.index')
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Kursus $kursus): RedirectResponse
    {
        if ($kursus->jadwalKelas()->exists()) {
            return back()->withErrors([
                'kursus' => 'Kursus tidak dapat dihapus karena sudah memiliki jadwal kelas.',
            ]);
        }

        $kursus->delete();

        return redirect()->route('admin.kursus.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    private function form(?Kursus $kursus): View
    {
        return view('admin.kursus.form', [
            'kursus'    => $kursus,
            'kategoris' => KategoriKursus::orderBy('nama')->get(),
        ]);
    }
}