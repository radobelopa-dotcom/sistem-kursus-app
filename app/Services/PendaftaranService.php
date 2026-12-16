<?php

namespace App\Services;

use App\Exceptions\AturanBisnisException;
use App\Models\JadwalKelas;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PendaftaranService
{
    /**
     * Mencatat pembayaran lunas dan memverifikasi pendaftaran.
     * Dipakai bersama oleh controller web dan API.
     *
     * @throws AturanBisnisException
     */
    public function verifikasiPembayaran(
        Pendaftaran $pendaftaran,
        float $jumlahBayar,
        string $metodePembayaran,
        User $pencatat
    ): Pendaftaran {
        if ($pencatat->role !== 'admin') {
            throw new AturanBisnisException('Hanya admin yang dapat memverifikasi pembayaran.', 403);
        }

        return DB::transaction(function () use ($pendaftaran, $jumlahBayar, $metodePembayaran, $pencatat) {
            // Kunci dulu, baru baca: dua admin yang menekan tombol bersamaan akan antre di sini.
            $jadwal = JadwalKelas::lockForUpdate()->findOrFail($pendaftaran->jadwal_kelas_id);
            $pendaftaran = Pendaftaran::lockForUpdate()->findOrFail($pendaftaran->id);

            if ($pendaftaran->status !== Pendaftaran::STATUS_MENUNGGU) {
                throw new AturanBisnisException('Pendaftaran ini sudah diproses.', 409);
            }

            if ($jadwal->kuotaPenuh()) {
                throw new AturanBisnisException('Kuota kelas sudah penuh, pembayaran tidak dapat diverifikasi.', 409);
            }

            Pembayaran::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id],
                [
                    'jumlah_bayar'      => $jumlahBayar,
                    'metode_pembayaran' => $metodePembayaran,
                    'status_pembayaran' => Pembayaran::STATUS_LUNAS,
                    'tanggal_bayar'     => now(),
                    'dicatat_oleh'      => $pencatat->id,
                ]
            );

            $pendaftaran->update(['status' => Pendaftaran::STATUS_TERVERIFIKASI]);

            return $pendaftaran;
        });
    }
}