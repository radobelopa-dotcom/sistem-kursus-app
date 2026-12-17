<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;

class KelasInstrukturTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    public function test_instruktur_hanya_melihat_kelas_yang_diampunya(): void
    {
        $jadwalSaya = $this->buatJadwal();
        $jadwalSaya->update(['nama_kelas' => 'Kelas Saya Sendiri']);
        $jadwalLain = $this->buatJadwal();
        $jadwalLain->update(['nama_kelas' => 'Kelas Milik Orang Lain']);

        $this->actingAs($jadwalSaya->instruktur)
            ->get(route('instruktur.kelas.index'))
            ->assertOk()
            ->assertSee('Kelas Saya Sendiri')
            ->assertDontSee('Kelas Milik Orang Lain');
    }

    public function test_hanya_peserta_terverifikasi_yang_tampil(): void
    {
        $jadwal = $this->buatJadwal();
        $terverifikasi = $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $menunggu = $this->buatPendaftaran($jadwal);

        $this->actingAs($jadwal->instruktur)
            ->get(route('instruktur.kelas.index'))
            ->assertSee($terverifikasi->user->name)
            ->assertDontSee($menunggu->user->name);
    }

    public function test_peserta_tidak_dapat_membuka_halaman_kelas_saya(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->get(route('instruktur.kelas.index'))
            ->assertForbidden();
    }
}