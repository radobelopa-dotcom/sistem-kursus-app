<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TampilanAdminInstrukturTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_instruktur_memiliki_tautan_kelas_saya(): void
    {
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        $this->actingAs($instruktur)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('href="' . route('instruktur.kelas.index') . '"', false);
    }

    public function test_verifikasi_pembayaran_memakai_layout_bersama(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('navbar-brand', false)
            ->assertSee('Tidak ada pendaftaran yang menunggu.');
    }
}
