<?php

namespace App\Http\Controllers;

use App\Exceptions\AturanBisnisException;
use App\Http\Requests\StorePembayaranRequest;
use App\Models\Pendaftaran;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(): View
    {
        $pendaftarans = Pendaftaran::with(['user', 'jadwalKelas', 'pembayaran'])
            ->where('status', Pendaftaran::STATUS_MENUNGGU)
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pendaftarans'));
    }

   public function store(
        StorePembayaranRequest $request,
        Pendaftaran $pendaftaran,
        PendaftaranService $service
    ): RedirectResponse {
        try {
            $service->verifikasiPembayaran(
                $pendaftaran,
                (float) $request->jumlah_bayar,
                $request->metode_pembayaran,
                $request->user()
            );
        } catch (AturanBisnisException $e) {
            return back()->withErrors(['pendaftaran' => $e->getMessage()]);
        }

        return back()->with('success', 'Pembayaran dicatat, pendaftaran terverifikasi.');
    }
}