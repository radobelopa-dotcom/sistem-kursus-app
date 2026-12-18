<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class ApiJadwalKursusTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    private function dataJadwal(int $kursusId, int $instrukturId): array
    {
        return [
            'kursus_id'     => $kursusId,
            'instruktur_id' => $instrukturId,
            'nama_kelas'    => 'Kelas Baru',
            'hari'          => 'Rabu',
            'jam_mulai'     => '08:00',
            'jam_selesai'   => '10:00',
            'kuota'         => 10,
        ];
    }

    public function test_admin_membuat_jadwal_dengan_instruktur_pilihannya(): void
    {
        $jadwal = $this->buatJadwal();
        Sanctum::actingAs($this->buatAdmin());

        $this->postJson('/api/jadwal', $this->dataJadwal($jadwal->kursus_id, $jadwal->instruktur_id))
            ->assertCreated()
            ->assertJsonPath('data.instruktur_id', $jadwal->instruktur_id);
    }

    public function test_jadwal_ditolak_bila_instruktur_bukan_berole_instruktur(): void
    {
        $jadwal = $this->buatJadwal();
        $admin = $this->buatAdmin();
        Sanctum::actingAs($admin);

        $this->postJson('/api/jadwal', $this->dataJadwal($jadwal->kursus_id, $admin->id))
            ->assertStatus(422)
            ->assertJsonValidationErrors('instruktur_id');
    }

    public function test_pencarian_kursus_tidak_memakai_kolom_yang_tidak_ada(): void
    {
        $this->buatJadwal();
        Sanctum::actingAs($this->buatAdmin());

        DB::enableQueryLog();

        $this->getJson('/api/kursus?search=English')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $sql = collect(DB::getQueryLog())->pluck('query')->implode(' ');
        $this->assertStringNotContainsString('judul', $sql);
    }

    public function test_kursus_tanpa_nama_ditolak_dengan_422(): void
    {
        Sanctum::actingAs($this->buatAdmin());

        $this->postJson('/api/kursus', ['deskripsi' => 'tanpa nama'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('nama_kursus');
    }
}