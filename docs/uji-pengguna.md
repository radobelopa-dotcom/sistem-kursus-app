# Hasil Uji Situs (Citra)

Situs: https://kursusenglish.my.id

Tanggal: 27-12-2026

HP dan browser:

## A. Admin (persiapan)

| No | Langkah | Seharusnya | Hasil sebenarnya | Status (Lolos/Gagal) | Screenshot |
|----|---------|------------|------------------|----------------------|------------|
| A1 | Login admin dengan kata sandi salah, lalu dengan kata sandi benar | Kata sandi salah ditolak, kata sandi benar berhasil masuk |lolos |lolos | |
| A2 | Buka Kelola Jadwal Kelas, tambah "english" dan "Kelas malam" dengan kuota 5 | Kedua kelas tersimpan dan tampil di daftar |lolos |lolos | |
| A3 | Logout | Berhasil keluar dari akun admin |berhasil |lolos | |

## B. Peserta (siswa)

| No | Langkah | Seharusnya | Hasil sebenarnya | Status (Lolos/Gagal) | Screenshot |
|----|---------|------------|------------------|----------------------|------------|
| B1 | Login sebagai siswa, tekan Daftar Kelas | Berhasil masuk dan halaman Daftar Kelas tampil |berhasil |lolos | |
| B2 | Coba daftar Kelas Penuh | Tidak bisa mendaftar |tidak dapat mendaftar |gagal | |
| B3 | Daftar " english" | Pendaftaran berhasil |berhasil |lolos | |
| B4 | Coba daftar " english" sekali lagi | Tidak bisa mendaftar dua kali |tidak dapat menekan tombol |gagal | |
| B5 | Buka menu Pendaftaran Saya | Status "english" belum terverifikasi (label kuning) |label kunig |lolos | |
| B6 | Ketik alamat https://kursusenglish.my.id/admin/pembayaran, kembali, lalu logout | Akses ditolak (403), lalu berhasil keluar |di tolak |gagal | |

## C. Admin (verifikasi pembayaran)

| No | Langkah | Seharusnya | Hasil sebenarnya | Status (Lolos/Gagal) | Screenshot |
|----|---------|------------|------------------|----------------------|------------|
| C1 | Login admin, buka Verifikasi Pembayaran | Halaman Verifikasi Pembayaran tampil |terverivikasi |lolos | |
| C2 | Catat pembayaran untuk "english", lalu logout | Muncul pesan berhasil, lalu berhasil keluar |berhasil |lolos | |

## D. Peserta (cek status)

| No | Langkah | Seharusnya | Hasil sebenarnya | Status (Lolos/Gagal) | Screenshot |
|----|---------|------------|------------------|----------------------|------------|
| D1 | Login siswa, buka Pendaftaran Saya, lalu logout | Label "english" berubah hijau, lalu berhasil keluar |hijau |lolos | |

## E. Instruktur

| No | Langkah | Seharusnya | Hasil sebenarnya | Status (Lolos/Gagal) | Screenshot |
|----|---------|------------|------------------|----------------------|------------|
| E1 | Login instruktur, ketik https://kursusenglish.my.id/instruktur/kelas | Halaman kelas instruktur terbuka |terbuka |lolos | |
| E2 | Cek daftar kelas, coba semua menu di atas, lalu logout | Daftar kelas tampil, semua menu terbuka tanpa error, lalu berhasil keluar |berhasil |lolos | |

## F. Uji pengguna (1 orang di luar tim)

| No | Langkah | Seharusnya | Hasil sebenarnya | Status (Lolos/Gagal) | Screenshot |
|----|---------|------------|------------------|----------------------|------------|
| F1 | Login sebagai siswa di HP, lalu serahkan HP ke penguji | Penguji memegang HP dengan akun siswa (bukan admin) |login siswa |lolos | |
| F2 | Minta penguji: "Daftar ke Kelas malam, lalu cek statusnya." Tanpa dibantu | Penguji berhasil mendaftar dan menemukan statusnya sendiri |berhasil |lolos | |
| F3 | Catat nama/inisial, hasil, waktu, bagian yang membingungkan, dan komentar | Semua data terisi di bagian di bawah |lengkap |lolos | |

## Uji pengguna luar tim

Inisial:Manto

Berhasil/tidak:berhasil

Waktu:15 mrnit

Yang membingungkan:tampilan navbar instruktur belum ada

Komentar:cukup baik

## Temuan tampilan di HP (terpotong atau terlalu kecil)

-

## Temuan error lain

-
