<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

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
