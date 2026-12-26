<?php

namespace Database\Seeders;

use App\Models\JadwalKelas;
use App\Models\Kursus;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Kata sandi akun uji. Di produksi WAJIB diisi lewat SEED_PASSWORD di .env;
        // di lokal boleh dikosongkan (memakai password123).
        $password = env('SEED_PASSWORD', app()->isProduction() ? null : 'password123');

        if (blank($password)) {
            throw new \RuntimeException('SEED_PASSWORD belum diisi di .env.');
        }

        // User::factory(10)->create();

        $admin = User::create([
            'name' => 'Admin Kursus',
            'email' => 'admin@kursus.test',
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $instruktur = User::create([
            'name' => 'Budi Santoso',
            'email' => 'instruktur@kursus.test',
            'password' => Hash::make($password),
            'role' => 'instruktur'
        ]);

        $siswa = User::create([
            'name' => 'Rina Wijaya',
            'email' => 'siswa@kursus.test',
            'password' => Hash::make($password),
            'role' => 'peserta'
        ]);

        $kursus = Kursus::create([
            'nama_kursus' => 'English Conversation & Grammar',
            'deskripsi' => 'Program latihan percakapan aktif dan tata bahasa sehari-hari.',
            'harga' => 450000,
            'durasi_minggu' => 6,
            'status' => 'aktif',
        ]);

        $jadwal = JadwalKelas::create([
            'kursus_id' => $kursus->id,
            'instruktur_id' => $instruktur->id,
            'nama_kelas' => 'Kelas Pagi A',
            'hari' => 'Senin & Rabu',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '10:30:00',
            'kuota' => 20,
        ]);

        JadwalKelas::create([
            'kursus_id' => $kursus->id,
            'instruktur_id' => $instruktur->id,
            'nama_kelas' => 'Sore B',
            'hari' => 'Selasa & Kamis',
            'jam_mulai' => '15:30:00',
            'jam_selesai' => '17:00:00',
            'kuota' => 15,
        ]);

        JadwalKelas::create([
            'kursus_id' => $kursus->id,
            'instruktur_id' => $instruktur->id,
            'nama_kelas' => 'Kelas Penuh',
            'hari' => 'Sabtu',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '14:30:00',
            'kuota' => 0,
        ]);

        $pendaftaran = Pendaftaran::create([
            'user_id' => $siswa->id,
            'jadwal_kelas_id' => $jadwal->id,
            'tanggal_daftar' => now()->toDateString(),
            'status' => 'terverifikasi',
        ]);

        Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'jumlah_bayar' => $kursus->harga,
            'metode_pembayaran' => 'transfer',
            'status_pembayaran' => 'lunas',
            'tanggal_bayar' => now(),
        ]);
    }
}