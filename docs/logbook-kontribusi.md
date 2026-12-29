# Logbook Kontribusi

Proyek: Sistem Informasi Pendaftaran Peserta pada Lembaga Kursus Bahasa Inggris (Kelompok 8, Pengembangan Web 3A)

Repositori: https://github.com/radobelopa-dotcom/sistem-kursus-app

Aturan pengisian:
- Setiap anggota mengisi bagiannya sendiri lewat pull request, supaya tiap baris punya jejak nama dan tanggal.
- Isi berkala (misalnya setiap selesai satu fitur), jangan dikumpulkan di akhir.
- Kolom bukti diisi kode commit, nomor PR, atau issue. Tanggal diambil dari `git log`.

Cara mengambil data commit:

```
git log --all --pretty=format:"%h|%ad|%an|%s" --date=short
```

## Satriah Kahar Djabal Tira (IK2511064)

Peran: bagian B (routing, controller, CRUD, logika bisnis) dan C (validasi, autentikasi, otorisasi, keamanan).

| Tanggal | Anggota | Tugas / hasil | Bukti commit/PR/issue | Status |
|---|---|---|---|---|
| 2026-12-01 | Satriah | Middleware CekRole dan alias `role` untuk pembatasan akses per role | ce67b99 (PR #1) | Selesai |
| 2026-12-01 | Satriah | LoginRequest (validasi login) dan AuthController (login, logout) | 4310069 (PR #1) | Selesai |
| 2026-12-01 | Satriah | Route dan view login serta dashboard | fb570eb (PR #1) | Selesai |
| 2026-12-01 | Satriah | Controller dan validasi pendaftaran dengan aturan kuota dan larangan daftar ganda | 1fd8234 (PR #2) | Selesai |
| 2026-12-01 | Satriah | Method `create` di PendaftaranController | 2f56210 (PR #2) | Selesai |
| 2026-12-01 | Satriah | Route dan halaman pendaftaran peserta | aa3400a (PR #2) | Selesai |
| 2026-12-01 | Satriah | Halaman pendaftaran dan tautan di dashboard | c3e8c98 (PR #2) | Selesai |
| 2026-12-01 | Satriah | Verifikasi pembayaran oleh admin dengan pengecekan kuota (transaksi database) | 5073dca (PR #3, merge 7dbf865) | Selesai |
| 2026-12-01 | Satriah | CRUD jadwal kelas untuk admin | d13c432 | Selesai |
| 2026-12-02 | Satriah | CRUD kursus dan kategori kursus untuk admin; perbaikan `$fillable` kategori pada model Kursus | 4bc59b6 (PR #4) | Selesai |
| 2026-12-01 s.d. 2026-12-02 | Satriah | Pengujian manual: login gagal, validasi kosong, 403 untuk role salah, daftar ganda, kuota penuh, hapus data yang masih dipakai | Catatan uji di deskripsi PR #2, #3, #4 | Selesai |
| 2026-12-16 | Satriah | Sanctum stateful, konstanta status dan method kuota, unit test, PendaftaranService | PR #14, #15, #16 | Selesai |
| 2026-12-17 | Satriah | Halaman Kelas Saya, tes akses, login, dan alur pendaftaran | PR #17, #18, #19 | Selesai |
| 2026-12-17 s.d. 2026-12-18 | Satriah | Pengamanan API menurut role, validasi API, pembatasan login | PR #20, #21 | Selesai |
| 2026-12-19 | Satriah | Layout bersama, sisa_kuota dengan withCount (N+1), aturan API pendaftaran, halaman Daftar Kelas dengan Fetch | PR #22, #23, #24, #25 | Selesai |
| 2026-12-20 | Satriah | Perbaikan typo pada down() migrasi | PR #26 | Selesai |
| 2026-12-26 | Satriah | Kata sandi seeder dari .env | PR #28 | Selesai |
| 2026-12-27 | Satriah | Hosting, deploy, dan konfigurasi produksi di kursusenglish.my.id | Situs online | Selesai |
| 2026-12-27 | Satriah | Menu Pendaftaran Saya hanya untuk peserta | PR #30 | Selesai |
| 2026-12-28 | Satriah | README untuk UAS dan pencarian di Daftar Kelas | PR #32, #33 | Selesai |
| 2026-12-28 | Satriah | Pengukuran kinerja daftar jadwal: 53 query menjadi 3 (50 kelas) | Laporan UAS | Selesai |
| 2026-12-26 s.d. 2026-12-28 | Satriah | Tinjauan dan merge PR rekan | PR #27, #31 | Selesai |
| 2026-12-28 s.d. 2026-12-29 | Satriah | Tinjauan dan merge PR rekan | PR #35, #36, #37, #38, #40, #41, #42, #43, #44 | Selesai |
| 2026-12-29 | Satriah | Memindahkan dan menamai ulang gambar panduan agar tampil | PR #39 | Selesai |

Ringkasan Satriah:
- Fitur yang dikerjakan: login dan logout, middleware role, validasi dengan Form Request, pendaftaran dengan aturan kuota, verifikasi pembayaran, CRUD jadwal kelas, kursus, dan kategori.
- Kendala: versi PHP laptop (8.3) lebih rendah dari syarat paket (8.4.1), kolom `kategori_kursus_id` belum masuk `$fillable` sehingga kategori tidak tersimpan, import `BelongsTo` hilang di model Kursus.
- Perbaikan: ganti versi PHP di Laragon, tambah kolom ke `$fillable`, tambah baris `use` pada model.

## Azarya Anugrah R.

Peran: bagian A (database, migration, seeder, relasi ORM) dan D (RESTful API, pengujian, integrasi, dokumentasi).

| Tanggal | Anggota | Tugas / hasil | Bukti commit/PR/issue | Status |
|---|---|---|---|---|
| 2026-12-01 | Azarya | Seeder jadwal Sore B dan Kelas Penuh | c6f6a37 | Selesai |
| 2026-12-01 | Azarya | Integrasi dan merge fitur pendaftaran | 37ac43a (PR #2) | Selesai |
| 2026-12-01 | Azarya | Integrasi dan merge fitur pembayaran | 7dbf865 (PR #3) | Selesai |
| 2026-12-02 | Azarya | Endpoint REST API auth, kursus, jadwal, dan pendaftaran | 3bed962 | Selesai |
| 2026-12-02 | Azarya | Integrasi dan merge fitur CRUD kursus | 58e4f96 (PR #4) | Selesai |
| 2026-12-03 | Azarya | Integrasi dan merge API pembayaran (awal) | e6f5120 (PR #5) | Selesai |
| 2026-12-07 | Azarya | Penambahan role admin pada `DatabaseSeeder` | 099f991 | Selesai |
| 2026-12-07 | Azarya | Laporan proyek UTS kelompok 8 (`docs/LAPORAN UTS KELOMPOK 8.pdf`) | 9c5956e | Selesai |
| 2026-12-07 | Azarya | Integrasi dan merge API pembayaran | dee1437 (PR #6), 0180d7a (PR #7) | Selesai |
| 2026-12-11 | Azarya | Integrasi dan merge pembaruan README | e5d1c4f (PR #8) | Selesai |
| 2026-12-12 | Azarya | Integrasi dan merge API pendaftaran-pembayaran serta API auth-kursus-jadwal | 0ba3ac0 (PR #9), cefa190 (PR #10) | Selesai |
| 2026-12-12 | Azarya | Integrasi dan merge panduan akun/README serta penambahan ERD final (`docs/erd_final.jpg`) | dce4431, 10979d6 (PR #11), 90f35f4 (PR #12) | Selesai |
| 2026-12-28 | Azarya | Pembaruan koleksi Postman v2.1 (api_auth_kursus_jadwal & api_pendaftaran_pembayaran) di docs/ tanpa token (ID uji lokal: instruktur_id: 2, kursus id: 2, jadwal id: 4) | 1e79891 (PR #37) | Selesai |

## Citra Meisya Tandai

| Tanggal | Anggota | Tugas / hasil | Bukti commit/PR/issue | Status |
|---|---|---|---|---|
| 2026-12-12 | Citra | Uji Postman dan lengkapi role auth, kursus, jadwal | 0c8eb2b | Selesai |
| 2026-12-27 | Citra | Uji situs online lewat ponsel (tiga peran) dan uji pengguna di luar tim | PR #31 | Selesai |
| 2026-12-27 | Citra | Tinjauan dan merge PR rekan | PR #29, #30 | Selesai |
| 2026-12-28 | Citra | Perbaikan status dan catatan hasil uji | PR #36 | Selesai |

## Munawwarah

| Tanggal | Anggota | Tugas / hasil | Bukti commit/PR/issue | Status |
|---|---|---|---|---|
| 2026-12-12 | Munawwarah | Lengkapi panduan Postman dan kontribusi tim di README | e4b8b69 | Selesai |
| 2026-12-18 | Munawwarah | Tinjauan dan merge PR rekan | PR #21 | Selesai |
| 2026-12-28 | Munawwarah | Tinjauan dan merge PR rekan | PR #34 | Selesai |
| 2026-12-29 | Munawwarah | Panduan pengguna bergambar per peran, termasuk 9 screenshot | PR #38 | Selesai |


## Vivin Dwi Agra

| Tanggal | Anggota | Tugas / hasil | Bukti commit/PR/issue | Status |
|---|---|---|---|---|
| 2026-12-12 | Vivin | Uji Postman dan lengkapi role pendaftaran serta pembayaran | 4e98292 | Selesai |
| 2026-12-28 | Vivin | Rapikan halaman Verifikasi Pembayaran dan tautan Kelas Saya, tambah 2 tes (46 tes lulus) | 54b479e (PR #35) | Selesai |
