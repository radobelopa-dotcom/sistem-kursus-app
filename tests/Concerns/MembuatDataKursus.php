<?php

namespace Tests\Concerns;

use App\Models\JadwalKelas;
use App\Models\Kursus;
use App\Models\Pendaftaran;
use App\Models\User;

trait MembuatDataKursus
{
    protected function buatJadwal(int $kuota = 20): JadwalKelas
    {
        $kursus = Kursus::create(['nama_kursus' => 'English Dasar ' . uniqid()]);
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        return JadwalKelas::create([
            'kursus_id'     => $kursus->id,
            'instruktur_id' => $instruktur->id,
            'nama_kelas'    => 'Kelas Uji',
            'hari'          => 'Senin',
            'jam_mulai'     => '08:00',
            'jam_selesai'   => '10:00',
            'kuota'         => $kuota,
        ]);
    }

    protected function buatPendaftaran(
        JadwalKelas $jadwal,
        string $status = Pendaftaran::STATUS_MENUNGGU
    ): Pendaftaran {
        return Pendaftaran::create([
            'user_id'         => User::factory()->create(['role' => 'peserta'])->id,
            'jadwal_kelas_id' => $jadwal->id,
            'tanggal_daftar'  => now()->toDateString(),
            'status'          => $status,
        ]);
    }

    protected function buatAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }
}