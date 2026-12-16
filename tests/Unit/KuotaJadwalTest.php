<?php

namespace Tests\Unit;

use App\Models\JadwalKelas;
use App\Models\Kursus;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KuotaJadwalTest extends TestCase
{
    use RefreshDatabase;

    private function buatJadwal(int $kuota): JadwalKelas
    {
        $kursus = Kursus::create(['nama_kursus' => 'English Dasar']);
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

    private function daftarkan(JadwalKelas $jadwal, string $status): void
    {
        Pendaftaran::create([
            'user_id'         => User::factory()->create()->id,
            'jadwal_kelas_id' => $jadwal->id,
            'tanggal_daftar'  => now()->toDateString(),
            'status'          => $status,
        ]);
    }

    public function test_hanya_pendaftaran_terverifikasi_yang_memakai_kuota(): void
    {
        $jadwal = $this->buatJadwal(kuota: 2);

        $this->daftarkan($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $this->daftarkan($jadwal, Pendaftaran::STATUS_MENUNGGU);

        $this->assertSame(1, $jadwal->jumlahTerisi());
        $this->assertSame(1, $jadwal->sisaKuota());
        $this->assertFalse($jadwal->kuotaPenuh());
    }

    public function test_kuota_penuh_saat_terverifikasi_sama_dengan_kuota(): void
    {
        $jadwal = $this->buatJadwal(kuota: 2);

        $this->daftarkan($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $this->daftarkan($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);

        $this->assertSame(0, $jadwal->sisaKuota());
        $this->assertTrue($jadwal->kuotaPenuh());
    }
}