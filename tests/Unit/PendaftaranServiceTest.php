<?php

namespace Tests\Unit;

use App\Exceptions\AturanBisnisException;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\PendaftaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatDataKursus;
use Tests\TestCase;

class PendaftaranServiceTest extends TestCase
{
    use RefreshDatabase;
    use MembuatDataKursus;

    private function verifikasiDitolak(Pendaftaran $pendaftaran, User $oleh): AturanBisnisException
    {
        try {
            (new PendaftaranService())->verifikasiPembayaran($pendaftaran, 150000, 'transfer', $oleh);
        } catch (AturanBisnisException $e) {
            return $e;
        }

        $this->fail('Verifikasi seharusnya ditolak.');
    }

    public function test_admin_dapat_memverifikasi_pembayaran(): void
    {
        $pendaftaran = $this->buatPendaftaran($this->buatJadwal(kuota: 2));

        $hasil = (new PendaftaranService())->verifikasiPembayaran(
            $pendaftaran, 150000, 'transfer', $this->buatAdmin()
        );

        $this->assertSame(Pendaftaran::STATUS_TERVERIFIKASI, $hasil->status);
        $this->assertDatabaseHas('pembayaran', [
            'pendaftaran_id'    => $pendaftaran->id,
            'status_pembayaran' => Pembayaran::STATUS_LUNAS,
        ]);
    }

    public function test_peserta_tidak_dapat_memverifikasi_pembayaran(): void
    {
        $pendaftaran = $this->buatPendaftaran($this->buatJadwal());

        $e = $this->verifikasiDitolak($pendaftaran, $pendaftaran->user);

        $this->assertSame(403, $e->getCode());
        $this->assertSame(Pendaftaran::STATUS_MENUNGGU, $pendaftaran->fresh()->status);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_verifikasi_ditolak_saat_kuota_penuh(): void
    {
        $jadwal = $this->buatJadwal(kuota: 1);
        $this->buatPendaftaran($jadwal, Pendaftaran::STATUS_TERVERIFIKASI);
        $menunggu = $this->buatPendaftaran($jadwal);

        $e = $this->verifikasiDitolak($menunggu, $this->buatAdmin());

        $this->assertSame(409, $e->getCode());
        $this->assertSame(Pendaftaran::STATUS_MENUNGGU, $menunggu->fresh()->status);
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_verifikasi_ditolak_untuk_pendaftaran_yang_sudah_diproses(): void
    {
        $sudah = $this->buatPendaftaran($this->buatJadwal(), Pendaftaran::STATUS_TERVERIFIKASI);

        $e = $this->verifikasiDitolak($sudah, $this->buatAdmin());

        $this->assertSame(409, $e->getCode());
        $this->assertDatabaseCount('pembayaran', 0);
    }
}