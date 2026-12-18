<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_navbar_instruktur_hanya_memuat_menu_instruktur(): void
    {
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        $this->actingAs($instruktur)
            ->get(route('instruktur.kelas.index'))
            ->assertOk()
            ->assertSee('href="' . route('instruktur.kelas.index') . '"', false)
            ->assertDontSee('href="' . route('admin.kursus.index') . '"', false)
            ->assertDontSee('href="' . route('pendaftaran.create') . '"', false);
    }

    public function test_layout_memuat_meta_csrf_dan_tombol_logout(): void
    {
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        $this->actingAs($instruktur)
            ->get(route('instruktur.kelas.index'))
            ->assertSee('<meta name="csrf-token"', false)
            ->assertSee('action="' . route('logout') . '"', false);
    }
}