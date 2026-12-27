<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Pola sama dengan HalamanDaftarKelasTest.php. Halaman ini memuat datanya
// lewat Fetch, jadi tes halaman cukup memeriksa bahwa halaman terbuka dan
// skripnya terpasang (tidak butuh data kursus dari MembuatDataKursus).
class HalamanPendaftaranSayaTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_membuka_halaman_pendaftaran_saya_dengan_skrip_fetch(): void
    {
        $peserta = User::factory()->create(['role' => 'peserta']);

        $this->actingAs($peserta)
            ->get(route('pendaftaran-saya.index'))
            ->assertOk()
            ->assertSee(route('pendaftaran-saya.index'), false)
            ->assertSee('id="daftar-pendaftaran"', false)
            ->assertSee('js/api.js', false)
            ->assertSee('js/pendaftaran-saya.js', false);
    }

    public function test_instruktur_tidak_dapat_membuka_halaman_pendaftaran_saya(): void
    {
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        $this->actingAs($instruktur)
            ->get(route('pendaftaran-saya.index'))
            ->assertForbidden();
    }

        public function test_menu_pendaftaran_saya_tidak_tampil_untuk_instruktur(): void
    {
        $instruktur = User::factory()->create(['role' => 'instruktur']);

        $this->actingAs($instruktur)
            ->get(route('instruktur.kelas.index'))
            ->assertOk()
            ->assertDontSee(route('pendaftaran-saya.index'), false);
    }

    // TANTANGAN (opsional): tulis satu tes lagi untuk tamu yang belum login.
    // Pastikan ia diarahkan ke halaman login. Lihat ExampleTest.php sebagai
    // contoh pola "tamu diarahkan".
}
