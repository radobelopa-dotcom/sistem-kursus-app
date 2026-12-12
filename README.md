# Sistem Informasi Pendaftaran Peserta pada Lembaga Kursus Bahasa Inggris

Proyek mata kuliah Pengembangan Web (kelas 3A), Kelompok 8, Universitas Mega Buana Palopo. Dosen pengampu: Abdul Malik, S.Kom., M.Cs.

Aplikasi web berbasis Laravel untuk mengelola kursus bahasa Inggris: admin mengelola kursus dan jadwal kelas, peserta mendaftar ke kelas, dan admin mencatat pembayaran yang memverifikasi pendaftaran. Tersedia juga RESTful API berautentikasi token (Laravel Sanctum).

## Fitur utama

- Login dan logout dengan tiga role: admin, instruktur, dan peserta
- Pembatasan akses per role di sisi server (middleware `role`)
- CRUD jadwal kelas, kursus, dan kategori kursus (khusus admin)
- Pendaftaran peserta ke jadwal kelas dengan aturan kuota dan larangan daftar ganda
- Pencatatan pembayaran oleh admin yang otomatis memverifikasi pendaftaran
- RESTful API (20 endpoint) dengan autentikasi token Sanctum dan Postman Collection

## Teknologi

- Laravel 13, PHP 8.4.1 atau lebih baru (dikembangkan dengan PHP 8.5)
- Laravel Sanctum untuk token API
- MySQL / MariaDB
- Bootstrap 5 (CDN)
- Git dan GitHub, Postman

## Role dan hak akses

| Role | Hak akses (aplikasi web) |
|---|---|
| Admin | Mengelola kursus, kategori, dan jadwal kelas; mencatat pembayaran dan memverifikasi pendaftaran |
| Instruktur | Login dan melihat dashboard; menjadi pengampu jadwal kelas (halaman khusus instruktur direncanakan di tahap UAS) |
| Peserta | Melihat daftar jadwal kelas dan mendaftar; melihat status pendaftaran sendiri |

Akses yang tidak sesuai role ditolak dengan **403**.

## Aturan bisnis

1. **Kuota penuh ditolak.** Kuota dihitung dari pendaftaran berstatus `terverifikasi` pada satu jadwal kelas. Jika sudah sama dengan atau melebihi `kuota`, pendaftaran baru ditolak.
2. **Daftar ganda ditolak.** Satu peserta tidak bisa mendaftar dua kali di jadwal kelas yang sama (validasi di aplikasi dan unique constraint di database).
3. **Pembayaran memverifikasi pendaftaran.** Saat admin mencatat pembayaran, pembayaran tersimpan (`lunas`) dan status pendaftaran berubah dari `menunggu` menjadi `terverifikasi` dalam satu transaksi database. Kuota dicek ulang saat verifikasi.
4. **Data yang masih dipakai tidak dapat dihapus.** Jadwal yang punya pendaftaran, kursus yang punya jadwal, dan kategori yang dipakai kursus ditolak penghapusannya.

## ERD

```mermaid
erDiagram
    KATEGORI_KURSUS ||--o{ KURSUS : memiliki
    KURSUS ||--o{ JADWAL_KELAS : memiliki
    USERS ||--o{ JADWAL_KELAS : "mengampu (instruktur)"
    USERS ||--o{ PENDAFTARAN : mendaftar
    JADWAL_KELAS ||--o{ PENDAFTARAN : dipilih
    PENDAFTARAN ||--o| PEMBAYARAN : dibayar
    USERS ||--o{ PEMBAYARAN : "dicatat oleh"

    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role
    }
    KATEGORI_KURSUS {
        bigint id PK
        string nama
        text deskripsi
    }
    KURSUS {
        bigint id PK
        string nama_kursus
        text deskripsi
        decimal harga
        int durasi_minggu
        string status
        bigint kategori_kursus_id FK
    }
    JADWAL_KELAS {
        bigint id PK
        bigint kursus_id FK
        bigint instruktur_id FK
        string nama_kelas
        string hari
        time jam_mulai
        time jam_selesai
        int kuota
    }
    PENDAFTARAN {
        bigint id PK
        bigint user_id FK
        bigint jadwal_kelas_id FK
        date tanggal_daftar
        string status
    }
    PEMBAYARAN {
        bigint id PK
        bigint pendaftaran_id FK
        decimal jumlah_bayar
        string metode_pembayaran
        string status_pembayaran
        timestamp tanggal_bayar
        bigint dicatat_oleh FK
    }
```

Relasi: one-to-many (kategori ke kursus, kursus ke jadwal kelas, jadwal kelas ke pendaftaran) dan one-to-one (pendaftaran ke pembayaran). `pendaftaran` juga menjadi tabel penghubung many-to-many antara `users` (peserta) dan `jadwal_kelas`, dengan unique constraint pada pasangan `user_id` dan `jadwal_kelas_id`. Tabel `personal_access_tokens` (bawaan Sanctum) menyimpan token API.

## Instalasi dan menjalankan aplikasi

Prasyarat: Git, PHP 8.4.1+ (dengan ekstensi umum Laravel), Composer, dan MySQL/MariaDB (misalnya Laragon atau XAMPP).

```bash
git clone https://github.com/radobelopa-dotcom/sistem-kursus-app.git
cd sistem-kursus-app
composer install
copy .env.example .env      # Linux/macOS: cp .env.example .env
php artisan key:generate
```

Buat database kosong (contoh: `sistem_kursus`), lalu isi pengaturan database di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_kursus
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration dan seeder, lalu server:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
Buka `http://127.0.0.1:8000`. File `.env` tidak ikut repositori; `.env.example` tidak berisi rahasia.

## Akun uji (dummy)

Dibuat oleh `database/seeders/DatabaseSeeder.php`.

| Role | Nama | Email | Password |
|---|---|---|---|
| Admin | Admin Kursus | admin@kursus.test | password123 |
| Instruktur | Budi Santoso | instruktur@kursus.test | password123 |
| Peserta | Rina Wijaya | siswa@kursus.test | password123 |


Seeder juga membuat contoh kursus ("English Conversation & Grammar") dan jadwal kelas, termasuk satu kelas berkuota 0 untuk menguji aturan kuota penuh.

## Halaman aplikasi (web)

| Method | URL | Role | Fungsi |
|---|---|---|---|
| GET, POST | `/login` | tamu | Form login |
| POST | `/logout` | login | Logout |
| GET | `/dashboard` | login | Dashboard sesuai role |
| GET, POST | `/pendaftaran` | peserta | Daftar jadwal kelas dan mendaftar |
| GET | `/admin/pembayaran` | admin | Daftar pendaftaran yang menunggu verifikasi |
| POST | `/admin/pendaftaran/{pendaftaran}/bayar` | admin | Catat pembayaran dan verifikasi |
| Resource | `/admin/jadwal` | admin | CRUD jadwal kelas |
| Resource | `/admin/kursus` | admin | CRUD kursus |
| Resource | `/admin/kategori` | admin | CRUD kategori kursus |

## RESTful API

Base URL: `http://127.0.0.1:8000/api`. Format data JSON. Semua endpoint di luar `register` dan `login` memerlukan token Sanctum pada header `Authorization: Bearer <token>`; permintaan tanpa token yang valid ditolak.

| Method | Endpoint | Fungsi | Role |
|---|---|---|---|
| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/register` | Daftar akun baru |
| POST | `/api/login` | Login dan mendapatkan token |
| POST | `/api/logout` | Logout (mencabut token) |
| GET | `/api/me` | Data pengguna yang sedang login |
| GET | `/api/user` | Data pengguna yang sedang login (bawaan Sanctum) |
| GET | `/api/kursus` | Daftar kursus |
| GET | `/api/kursus/{id}` | Detail kursus |
| POST | `/api/kursus` | Tambah kursus |
| PUT | `/api/kursus/{id}` | Ubah kursus |
| DELETE | `/api/kursus/{id}` | Hapus kursus |
| GET | `/api/jadwal` | Daftar jadwal kelas |
| GET | `/api/jadwal/{id}` | Detail jadwal kelas |
| POST | `/api/jadwal` | Tambah jadwal kelas |
| PUT | `/api/jadwal/{id}` | Ubah jadwal kelas |
| DELETE | `/api/jadwal/{id}` | Hapus jadwal kelas |
| GET | `/api/pendaftaran` | Daftar pendaftaran | peserta, admin |
| GET | `/api/pendaftaran/{id}` | Detail pendaftaran | peserta (milik sendiri), admin |
| POST | `/api/pendaftaran` | Buat pendaftaran | peserta |
| PATCH | `/api/pendaftaran/{id}/status` | Ubah status pendaftaran | admin, instruktur |
| POST | `/api/pendaftaran/{id}/bayar` | Catat pembayaran pendaftaran | peserta (membayar sendiri) |
| GET | `/api/pendaftaran` | Daftar pendaftaran |
| GET | `/api/pendaftaran/{id}` | Detail pendaftaran |
| POST | `/api/pendaftaran` | Buat pendaftaran |
| PATCH | `/api/pendaftaran/{id}/status` | Ubah status pendaftaran |
| POST | `/api/pendaftaran/{id}/bayar` | Catat pembayaran pendaftaran |

> TODO: tambahkan kolom role yang berhak untuk tiap endpoint setelah diverifikasi di controller API (`app/Http/Controllers/Api`) dan lewat uji di Postman.

Status code yang dipakai: 200/201 (sukses), 204 (hapus tanpa isi), 401 (belum login atau token tidak valid), 403 (tanpa izin), 404 (data tidak ditemukan), 422 (validasi gagal).

## Pengujian dengan Postman

> TODO: tulis nama dan lokasi file koleksi Postman (kemungkinan di folder `docs/`) dan cara memakainya (import file, atur variabel base URL, lakukan request login lalu pakai tokennya).

Koleksi mencakup skenario sukses dan gagal: validasi, data tidak ditemukan, dan akses ditolak.

## Alur demo singkat

1. Login sebagai instruktur dan buka `/pendaftaran`: ditolak (403).
2. Login sebagai peserta, daftar ke kelas berkuota biasa (berhasil), daftar lagi di kelas yang sama (ditolak), lalu daftar di kelas berkuota 0 (ditolak).
3. Login sebagai admin, catat pembayaran: status pendaftaran menjadi `terverifikasi`.
4. Sebagai admin, uji CRUD dan penghapusan data yang masih dipakai (ditolak).
5. Uji API di Postman: login, ambil token, lalu akses endpoint dengan dan tanpa token.

## Pembagian tugas dan kontribusi

| Anggota | Peran | Kontribusi |
|---|---|---|
| Azarya Anugrah R. | A dan D | Migration, seeder, model, relasi; RESTful API dan Postman Collection |
| Satriah Kahar Djabal Tira | B dan C | Login/logout, middleware role, validasi (Form Request); pendaftaran dan aturan kuota, verifikasi pembayaran, CRUD jadwal kelas, kursus, dan kategori |
| Citra Meisya Tandai | TODO | TODO |
| Munawwarah | TODO | TODO |
| Vivin Dwi Agra | TODO | TODO |

Setiap fitur dikerjakan di branch sendiri dan digabung ke `main` lewat pull request. Bukti kontribusi lengkap ada di riwayat commit dan pull request repositori ini.

## Penggunaan AI

Asisten AI dipakai untuk membantu menyusun kerangka kode, menjelaskan pesan error, dan merencanakan langkah kerja. Semua kode diuji manual oleh anggota yang bersangkutan (skenario berhasil, gagal, dan akses ditolak). Rincian per anggota ada di logbook kontribusi dan catatan penggunaan AI.

## Rilis dan rencana

- `uts-v1.0`: Milestone 1 (back-end berfungsi dan teruji)
- Rencana UAS: antarmuka responsif dan halaman khusus instruktur, integrasi front-end dengan API (Fetch/Axios), pengujian otomatis (unit dan feature test), optimasi query, deployment ke URL publik, dan dokumentasi lengkap
