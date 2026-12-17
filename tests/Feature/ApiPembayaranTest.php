<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;

class ApiPembayaranTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    private array $bayar = ['jumlah_bayar' => 150000, 'metode_pembayaran' => 'transfer'];

    public function test_peserta_tidak_dapat_memaksa_verifikasi_lewat_api(): void
    {
        $pendaftaran = $this->buatPendaftaran($this->buatJadwal());

        Sanctum::actingAs($pendaftaran->user);

        $this->postJson("/api/pendaftaran/{$pendaftaran->id}/bayar", $this->bayar + ['status_pembayaran' => 'lunas'])
            ->assertForbidden();

        $this->assertSame(Pendaftaran::STATUS_MENUNGGU, $pendaftaran->fresh()->status);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_admin_memverifikasi_lewat_api(): void
    {
        $pendaftaran = $this->buatPendaftaran($this->buatJadwal(kuota: 2));

        Sanctum::actingAs($this->buatAdmin());

        $this->postJson("/api/pendaftaran/{$pendaftaran->id}/bayar", $this->bayar)
            ->assertCreated()
            ->assertJsonPath('data.status', Pendaftaran::STATUS_TERVERIFIKASI);
    }

    public function test_api_menolak_verifikasi_saat_kuota_penuh(): void
    {
        $jadwal = $this->buatJadwal(kuota: 1);
        $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $menunggu = $this->buatPendaftaran($jadwal);

        Sanctum::actingAs($this->buatAdmin());

        $this->postJson("/api/pendaftaran/{$menunggu->id}/bayar", $this->bayar)
            ->assertStatus(409);

        $this->assertSame(Pendaftaran::STATUS_MENUNGGU, $menunggu->fresh()->status);
    }
}