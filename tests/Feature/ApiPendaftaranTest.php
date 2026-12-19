<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;

class ApiPendaftaranTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    private function peserta(): User
    {
        return User::factory()->create(['role' => 'peserta']);
    }

    private function hitungQueryDaftar(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->getJson('/api/pendaftaran')->assertOk();

        return count(DB::getQueryLog());
    }

    public function test_peserta_mendaftar_lewat_api_dengan_status_menunggu(): void
    {
        $jadwal = $this->buatJadwal();
        $peserta = $this->peserta();
        Sanctum::actingAs($peserta);

        $this->postJson('/api/pendaftaran', ['jadwal_kelas_id' => $jadwal->id])
            ->assertCreated()
            ->assertJsonPath('data.user_id', $peserta->id)
            ->assertJsonPath('data.status', Pendaftaran::STATUS_MENUNGGU);
    }

    public function test_pendaftaran_api_ditolak_saat_kuota_penuh(): void
    {
        $jadwal = $this->buatJadwal(kuota: 1);
        $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $peserta = $this->peserta();
        Sanctum::actingAs($peserta);

        $this->postJson('/api/pendaftaran', ['jadwal_kelas_id' => $jadwal->id])
            ->assertStatus(409);

        $this->assertDatabaseMissing('pendaftaran', ['user_id' => $peserta->id]);
    }

    public function test_daftar_ganda_lewat_api_ditolak(): void
    {
        $jadwal = $this->buatJadwal();
        $pendaftaran = $this->buatPendaftaran($jadwal);
        Sanctum::actingAs($pendaftaran->user);

        $this->postJson('/api/pendaftaran', ['jadwal_kelas_id' => $jadwal->id])
            ->assertStatus(422)
            ->assertJsonValidationErrors('jadwal_kelas_id');
    }

    public function test_admin_tidak_dapat_mendaftar_lewat_api(): void
    {
        $jadwal = $this->buatJadwal();
        Sanctum::actingAs($this->buatAdmin());

        $this->postJson('/api/pendaftaran', ['jadwal_kelas_id' => $jadwal->id])
            ->assertForbidden();
    }

    public function test_peserta_hanya_melihat_pendaftarannya_sendiri(): void
    {
        $jadwal = $this->buatJadwal();
        $milikku = $this->buatPendaftaran($jadwal);
        $this->buatPendaftaran($jadwal);
        Sanctum::actingAs($milikku->user);

        $this->getJson('/api/pendaftaran')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $milikku->id);
    }

    public function test_peserta_tidak_dapat_membuka_pendaftaran_orang_lain(): void
    {
        $punyaOrang = $this->buatPendaftaran($this->buatJadwal());
        Sanctum::actingAs($this->peserta());

        $this->getJson("/api/pendaftaran/{$punyaOrang->id}")
            ->assertNotFound();
    }

    public function test_instruktur_hanya_melihat_pendaftar_di_kelasnya(): void
    {
        $jadwalSaya = $this->buatJadwal();
        $jadwalLain = $this->buatJadwal();
        $dikelasku = $this->buatPendaftaran($jadwalSaya);
        $this->buatPendaftaran($jadwalLain);
        Sanctum::actingAs($jadwalSaya->instruktur);

        $this->getJson('/api/pendaftaran')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $dikelasku->id);
    }

    public function test_daftar_pendaftaran_memuat_jadwal_kursus_dan_pembayaran(): void
    {
        $this->buatPendaftaran($this->buatJadwal());
        Sanctum::actingAs($this->buatAdmin());

        $this->getJson('/api/pendaftaran')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['jadwal_kelas' => ['kursus'], 'pembayaran']]]);
    }

    public function test_jumlah_query_daftar_pendaftaran_tidak_bertambah_seiring_data(): void
    {
        $jadwal = $this->buatJadwal();
        foreach (range(1, 3) as $i) {
            $this->buatPendaftaran($jadwal);
        }
        Sanctum::actingAs($this->buatAdmin());

        $untuk3 = $this->hitungQueryDaftar();

        foreach (range(1, 3) as $i) {
            $this->buatPendaftaran($jadwal);
        }

        $untuk6 = $this->hitungQueryDaftar();

        $this->assertSame($untuk3, $untuk6);
    }
}