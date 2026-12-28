<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanDaftarKelasTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_membuka_halaman_daftar_kelas_dengan_skrip_fetch(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->get(route('pendaftaran.create'))
            ->assertOk()
            ->assertSee('id="daftar-kelas"', false)
            ->assertSee('js/api.js', false)
            ->assertSee('js/daftar-kelas.js', false);
    }

    public function test_halaman_daftar_kelas_memiliki_pencarian(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->get(route('pendaftaran.create'))
            ->assertOk()
            ->assertSee('id="cari-kelas"', false)
            ->assertSee('id="hapus-filter"', false);
    }

    public function test_instruktur_tidak_dapat_membuka_halaman_daftar_kelas(): void
    {
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        $this->actingAs($instruktur)
            ->get(route('pendaftaran.create'))
            ->assertForbidden();
    }
}