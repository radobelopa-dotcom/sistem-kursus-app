<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;

class AlurPendaftaranTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    public function test_admin_memverifikasi_pembayaran_dan_status_menjadi_terverifikasi(): void
    {
        $pendaftaran = $this->buatPendaftaran($this->buatJadwal(kuota: 2));

        $response = $this->actingAs($this->buatAdmin())
            ->post(route('admin.pembayaran.store', $pendaftaran), [
                'jumlah_bayar'      => 150000,
                'metode_pembayaran' => 'transfer',
            ]);

        $response->assertSessionHas('success');
        $this->assertSame(Pendaftaran::STATUS_TERVERIFIKASI, $pendaftaran->fresh()->status);
    }

    public function test_pendaftaran_ditolak_saat_kuota_penuh(): void
    {
        $jadwal = $this->buatJadwal(kuota: 1);
        $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $peserta = User::factory()->create(['role' => 'peserta']);

        $response = $this->actingAs($peserta)
            ->post(route('pendaftaran.store'), ['jadwal_kelas_id' => $jadwal->id]);

        $response->assertSessionHasErrors(['jadwal_kelas_id' => 'Kuota kelas sudah penuh.']);
        $this->assertDatabaseMissing('pendaftaran', ['user_id' => $peserta->id]);
    }

    public function test_daftar_ganda_di_kelas_yang_sama_ditolak(): void
    {
        $jadwal = $this->buatJadwal(kuota: 5);
        $pendaftaran = $this->buatPendaftaran($jadwal);

        $this->actingAs($pendaftaran->user)
            ->post(route('pendaftaran.store'), ['jadwal_kelas_id' => $jadwal->id])
            ->assertSessionHasErrors(['jadwal_kelas_id' => 'Anda sudah terdaftar di kelas ini.']);

        $this->assertDatabaseCount('pendaftaran', 1);
    }
}