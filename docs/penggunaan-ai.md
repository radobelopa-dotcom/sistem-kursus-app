# Catatan Penggunaan AI

Proyek: Sistem Informasi Pendaftaran Peserta pada Lembaga Kursus Bahasa Inggris (Kelompok 8, Pengembangan Web 3A)

Ketentuan panduan: AI coding assistant diperbolehkan untuk belajar, debugging, dan asistensi kode, selama alat, tujuan, hasil yang digunakan, dan verifikasi manual dicatat. Setiap anggota wajib memahami, menguji, dan bertanggung jawab atas kode yang diserahkan. AI dan bantuan anggota lain tidak digunakan pada asesmen individu.

Isi catatan ini dengan jujur sesuai yang benar-benar terjadi pada masing-masing anggota.

## Satriah Kahar Djabal Tira (IK2511064)

| Anggota / tanggal | Alat dan tujuan | Bagian yang digunakan | Verifikasi / hasil |
|---|---|---|---|
| Satriah / 29-11-2026 | Asisten AI (Claude): menyiapkan lingkungan (Laragon, versi PHP, Composer, Git) dan memecahkan error instalasi | Langkah instalasi dan konfigurasi `.env` | Dijalankan sendiri; `php -v`, `composer install`, `php artisan migrate` berhasil |
| Satriah / 1-12-2026 | Asisten AI (Claude): kerangka kode login, logout, Form Request, dan middleware role | AuthController, LoginRequest, CekRole, route dan view login | Dicek sintaks dengan `php -l`; diuji di browser: login gagal, form kosong, login benar, 403 untuk role salah |
| Satriah / 1-12-2026 | Asisten AI (Claude): kerangka controller pendaftaran dan aturan bisnis kuota | PendaftaranController, StorePendaftaranRequest, view pendaftaran | Diuji manual: pendaftaran berhasil, daftar ganda ditolak, kuota penuh ditolak |
| Satriah / 1-12-2026 | Asisten AI (Claude): kerangka verifikasi pembayaran dengan transaksi database | PembayaranController, StorePembayaranRequest, view admin pembayaran | Diuji manual: pembayaran dicatat, status menjadi terverifikasi, peserta mendapat 403 di halaman admin |
| Satriah / 1-12-2026 s.d 2-12-2026 | Asisten AI (Claude): kerangka CRUD jadwal kelas, kursus, dan kategori | Controller, Form Request, view, dan route resource | Diuji manual: tambah, ubah, hapus, validasi, hapus data yang masih dipakai ditolak, 403 untuk peserta |
| Satriah / 2-12-2026 | Asisten AI (Claude): menjelaskan pesan error dan mencari penyebabnya | Perbaikan import `BelongsTo` dan `$fillable` pada model Kursus | Error hilang; kategori tersimpan saat diuji |
| Satriah / 2-12-2026 s.d 11-12-2026 | Asisten AI (Claude): menyusun dokumentasi | Draf README, gambar ERD dari kode Mermaid, catatan presentasi, PRD UAS | Isi dicocokkan dengan kode dan database yang sebenarnya, lalu diperbaiki |
| Satriah / 27-12-2026 | Asisten AI (Claude): menemukan bug menu dan menyusun tes | navbar.blade.php dan HalamanPendaftaranSayaTest (PR #30) | Tes gagal dulu (42 lulus, 1 gagal), lalu 43 lulus; dicek di situs online; di-merge Citra |
| Satriah / 28-12-2026 | Asisten AI (Claude): menyusun README | README.md (PR #32) | Perubahan dicek dengan git diff; di-merge Vivin |
| Satriah / 28-12-2026 | Asisten AI (Claude): menulis fitur pencarian dan tesnya | daftar-kelas.js, create.blade.php, HalamanDaftarKelasTest (PR #33) | 44 tes lulus; dicoba di lokal dan situs online; di-merge rekan |
| Satriah / 28-12-2026 | Asisten AI (Claude): cara mengukur kinerja dan draf laporan UAS | Berkas ukur sementara (tidak di-commit), draf laporan | Diukur sendiri, tiga kali per kondisi; isi laporan dilengkapi dan diperiksa sebelum dikumpulkan |
| Satriah / 29-12-2026 | Asisten AI (Claude): perintah git mv untuk merapikan gambar panduan | docs/panduan (PR #39) | git status menunjukkan 9 renamed; preview dicek di VS Code; di-merge rekan |

Catatan pemahaman: bagian di atas dipelajari dan dapat dijelaskan sendiri (alur login dan sesi, perbedaan 401 dan 403, aturan kuota, transaksi pada verifikasi pembayaran, alasan data yang masih dipakai tidak boleh dihapus).

## Azarya Anugrah R.

| Anggota / tanggal | Alat dan tujuan | Bagian yang digunakan | Verifikasi / hasil |
|---|---|---|---|
| Azarya / 2026-12-01 s.d. 2026-12-07 | Asisten AI: perancangan skema database, migration, relasi ORM, dan data seeder | Migration, relasi model/ORM, `DatabaseSeeder`, dan seeder jadwal (`c6f6a37`, `099f991`) | Migrasi dan seeding dijalankan; relasi serta data awal (`jadwal Sore B`, `Kelas Penuh`, `role admin`) terverifikasi di database |
| Azarya / 2026-12-02 s.d. 2026-12-12 | Asisten AI: penyusunan dan pengujian endpoint RESTful API serta alur autentikasi/token | Endpoint API auth, kursus, jadwal, pendaftaran, dan pembayaran (`3bed962`, PR #5–#10) | Diuji di Postman (`200`, `201`, `404`, `422`, dan `200 Logout` dengan token admin/variabel collection) |
| Azarya / 2026-12-07 s.d. 2026-12-12 | Asisten AI: asistensi penyusunan dokumentasi proyek dan diagram ERD | Laporan UTS (`LAPORAN UTS KELOMPOK 8.pdf`), README/panduan, dan ERD final (`9c5956e`, `dce4431`, PR #11–#12) | Dicocokkan dengan struktur database, endpoint API, dan alur aplikasi yang berjalan |
| Azarya / 2026-12-28 s.d. 2026-12-29 | Asisten AI: review alur Git, draf deskripsi PR, dan pengecekan perintah | Koleksi Postman di `docs/`, `docs/logbook-kontribusi.md`, `docs/penggunaan-ai.md` (`1e79891`, PR #37, PR #40) | Memeriksa langsung diff di GitHub, memastikan tidak ada token yang ikut ter-commit, serta mencocokkan ID uji lokal |

## Citra Meisya Tandai

| Anggota / tanggal | Alat dan tujuan | Bagian yang digunakan | Verifikasi / hasil |
|---|---|---|---|
| Citra / 2026-12-12 | Asisten AI: asistensi pengujian endpoint API dan pengecekan hak akses role | Dokumentasi/pengujian API auth, kursus, dan jadwal (`0c8eb2b`) | Diuji di Postman dan dicocokkan dengan aturan role pada endpoint terkait |
| Citra / 27-12-2026 | Asisten AI (Claude): panduan langkah uji situs dan cara mengisi GitHub | docs/uji-pengguna.md (PR #31, #36) | Uji dijalankan sendiri di ponsel, hasil dicatat sesuai yang tampil |

## Munawwarah

| Anggota / tanggal | Alat dan tujuan | Bagian yang digunakan | Verifikasi / hasil |
|---|---|---|---|
| Munawwarah / 2026-12-12 | Asisten AI: menyusun dan merapikan panduan penggunaan serta dokumentasi kontribusi | Panduan Postman dan bagian kontribusi tim di `README.md` (`e4b8b69`) | Dicek keterbacaannya dan dicocokkan dengan alur proyek serta daftar kontributor |
| Munawwarah / 29-12-2026 | Asisten AI (Claude): kerangka teks panduan dan langkah upload | docs/panduan-pengguna.md (PR #38) | Screenshot diambil sendiri dan dicocokkan dengan tampilan situs |

## Vivin Dwi Agra

| Anggota / tanggal | Alat dan tujuan | Bagian yang digunakan | Verifikasi / hasil |
|---|---|---|---|
| Vivin / 2026-12-12 | Asisten AI: asistensi pengujian endpoint API dan pengecekan hak akses role | Dokumentasi/pengujian API pendaftaran dan pembayaran (`4e98292`) | Diuji di Postman dan dicocokkan dengan aturan role pendaftaran serta pembayaran |
| Vivin / 2026-12-28 | Claude: menyusun kode tampilan dan tes, membantu perintah terminal dan Git | Halaman Verifikasi Pembayaran, tautan Kelas Saya, dan `TampilanAdminInstrukturTest.php` (`54b479e`, PR #35) | Dicek dengan git status (3 berkas), php artisan test (46 lulus)|

Catatan pemahaman: bagian di atas diperiksa dan disesuaikan dengan hasil pengujian endpoint pendaftaran dan pembayaran.
