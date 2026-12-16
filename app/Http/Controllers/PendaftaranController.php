<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendaftaranRequest;
use App\Models\JadwalKelas;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class PendaftaranController extends Controller
{
    public function create(): View
    {
        $jadwals = JadwalKelas::with(['kursus', 'instruktur'])->get();

        return view('pendaftaran.create', compact('jadwals'));
    }
    
    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $jadwal = JadwalKelas::findOrFail($request->jadwal_kelas_id);

        if ($jadwal->kuotaPenuh()) {
            return back()->withErrors([
                'jadwal_kelas_id' => 'Kuota kelas sudah penuh.',
            ]);
        }

        Pendaftaran::create([
            'user_id'         => $request->user()->id,
            'jadwal_kelas_id' => $jadwal->id,
            'tanggal_daftar'  => now()->toDateString(),
            'status'          => Pendaftaran::STATUS_MENUNGGU,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil, menunggu verifikasi pembayaran.');
    }
}