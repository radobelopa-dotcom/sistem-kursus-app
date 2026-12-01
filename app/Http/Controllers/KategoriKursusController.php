<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriKursusRequest;
use App\Models\KategoriKursus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriKursusController extends Controller
{
    public function index(): View
    {
        $kategoris = KategoriKursus::withCount('kursus')->orderBy('nama')->get();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create(): View
    {
        return view('admin.kategori.form', ['kategori' => null]);
    }

    public function store(KategoriKursusRequest $request): RedirectResponse
    {
        KategoriKursus::create($request->validated());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriKursus $kategori): View
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(KategoriKursusRequest $request, KategoriKursus $kategori): RedirectResponse
    {
        $kategori->update($request->validated());

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriKursus $kategori): RedirectResponse
    {
        if ($kategori->kursus()->exists()) {
            return back()->withErrors([
                'kategori' => 'Kategori tidak dapat dihapus karena masih dipakai oleh kursus.',
            ]);
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}