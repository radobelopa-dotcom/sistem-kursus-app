<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstrukturController extends Controller
{
    public function kelasSaya(Request $request): View
    {
        $jadwals = $request->user()
            ->jadwalKelas()
            ->with([
                'kursus',
                'pendaftarans' => fn ($query) => $query
                    ->where('status', Pendaftaran::STATUS_TERVERIFIKASI)
                    ->with('user'),
            ])
            ->orderBy('hari')
            ->get();

        return view('instruktur.kelas.index', compact('jadwals'));
    }
}