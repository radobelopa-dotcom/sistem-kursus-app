<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranRequest;
use App\Models\JadwalKelas;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(): View
    {
        $pendaftarans = Pendaftaran::with(['user', 'jadwalKelas', 'pembayaran'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pendaftarans'));
    }

    public function store(StorePembayaranRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        if ($pendaftaran->status !== 'menunggu') {
            return back()->withErrors(['pendaftaran' => 'Pendaftaran ini sudah diproses.']);
        }

        $berhasil = DB::transaction(function () use ($request, $pendaftaran) {
            $jadwal = JadwalKelas::lockForUpdate()->findOrFail($pendaftaran->jadwal_kelas_id);

            $terisi = Pendaftaran::where('jadwal_kelas_id', $jadwal->id)
                ->where('status', 'terverifikasi')
                ->count();

            if ($terisi >= $jadwal->kuota) {
                return false;
            }

            Pembayaran::unguarded(function () use ($request, $pendaftaran) {
                Pembayaran::updateOrCreate(
                    ['pendaftaran_id' => $pendaftaran->id],
                    [
                        'jumlah_bayar'      => $request->jumlah_bayar,
                        'metode_pembayaran' => $request->metode_pembayaran,
                        'status_pembayaran' => 'lunas',
                        'tanggal_bayar'     => now(),
                        'dicatat_oleh'      => $request->user()->id,
                    ]
                );
            });

            $pendaftaran->update(['status' => 'terverifikasi']);

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors(['pendaftaran' => 'Kuota kelas sudah penuh, pembayaran tidak dapat diverifikasi.']);
        }

        return back()->with('success', 'Pembayaran dicatat, pendaftaran terverifikasi.');
    }
}