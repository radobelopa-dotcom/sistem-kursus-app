<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_tidak_dapat_membuka_halaman_admin(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->get(route('admin.pembayaran.index'))
            ->assertForbidden();
    }

    public function test_endpoint_api_tanpa_token_mendapat_401(): void
    {
        $this->getJson('/api/kursus')
            ->assertUnauthorized();
    }
}