<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_mengarah_ke_dashboard(): void
    {
        $user = User::factory()->create([
            'email'    => 'uji@kursus.test',
            'password' => Hash::make('rahasia123'),
            'role'     => 'peserta',
        ]);

        $this->post(route('login'), ['email' => 'uji@kursus.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->create([
            'email'    => 'uji@kursus.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->from(route('login'))
            ->post(route('login'), ['email' => 'uji@kursus.test', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }
}