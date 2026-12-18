<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;

class ApiSisaKuotaTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    private function hitungQueryDaftarJadwal(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->getJson('/api/jadwal')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['sisa_kuota']]]);

        return count(DB::getQueryLog());
    }

    public function test_sisa_kuota_dihitung_dari_peserta_terverifikasi(): void
    {
        $jadwal = $this->buatJadwal(kuota: 5);
        $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $this->buatPendaftaran($jadwal);

        Sanctum::actingAs($this->buatAdmin());

        $this->getJson('/api/jadwal')
            ->assertOk()
            ->assertJsonPath('data.0.sisa_kuota', 3);
    }

    public function test_jumlah_query_daftar_jadwal_tidak_bertambah_seiring_jumlah_kelas(): void
    {
        foreach (range(1, 3) as $i) {
            $this->buatJadwal();
        }

        Sanctum::actingAs($this->buatAdmin());

        $queryUntuk3Kelas = $this->hitungQueryDaftarJadwal();

        foreach (range(1, 3) as $i) {
            $this->buatJadwal();
        }

        $queryUntuk6Kelas = $this->hitungQueryDaftarJadwal();

        $this->assertSame($queryUntuk3Kelas, $queryUntuk6Kelas);
    }
}