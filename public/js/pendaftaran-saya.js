(function () {
    const el = {
        memuat: document.getElementById('status-memuat'),
        gagal: document.getElementById('status-gagal'),
        pesanGagal: document.getElementById('pesan-gagal'),
        kosong: document.getElementById('status-kosong'),
        daftar: document.getElementById('daftar-pendaftaran'),
        cobaLagi: document.getElementById('tombol-coba-lagi'),
    };

    // Status yang dikenal aplikasi. Nilai di luar daftar ini (misalnya data lama
    // "dikonfirmasi") tetap ditampilkan apa adanya, supaya tidak salah tampil
    // sebagai status lain tanpa ada galat.
    const LABEL_STATUS = {
        menunggu: { teks: 'Menunggu verifikasi', kelas: 'text-bg-warning' },
        terverifikasi: { teks: 'Terverifikasi', kelas: 'text-bg-success' },
    };

    const formatRupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    });

    // Sama dengan daftar-kelas.js: tampilkan satu keadaan, sembunyikan yang lain.
    function tampilkan(keadaan) {
        el.memuat.classList.toggle('d-none', keadaan !== 'memuat');
        el.gagal.classList.toggle('d-none', keadaan !== 'gagal');
        el.kosong.classList.toggle('d-none', keadaan !== 'kosong');
        el.daftar.classList.toggle('d-none', keadaan !== 'daftar');
    }

    // Membuat elemen dengan textContent (bukan innerHTML) agar data dari server
    // tidak pernah dibaca sebagai HTML (mencegah XSS).
    function buat(tag, kelas, teks) {
        const node = document.createElement(tag);
        if (kelas) node.className = kelas;
        if (teks !== undefined) node.textContent = teks;
        return node;
    }

    function pesanGalat(galat) {
        if (galat.status === 401 || galat.status === 419) {
            return 'Sesi Anda berakhir. Muat ulang halaman dan login kembali.';
        }
        return galat.message;
    }

    function potongJam(jam) {
        return String(jam).slice(0, 5);
    }

    // "2026-12-19" dibaca sebagai UTC, jadi tampilkan juga dengan zona UTC
    // agar tanggalnya tidak bergeser sehari.
    function formatTanggal(teks) {
        const tanggal = new Date(teks);
        if (Number.isNaN(tanggal.getTime())) return '-';
        return tanggal.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC',
        });
    }

    // pembayaran bernilai null selama pendaftaran masih menunggu verifikasi,
    // jadi kasus null harus ditangani sebelum membaca isinya.
    function barisPembayaran(pembayaran) {
        if (!pembayaran) {
            return buat('p', 'text-muted mb-0', 'Belum ada pembayaran tercatat.');
        }
        const jumlah = formatRupiah.format(Number(pembayaran.jumlah_bayar));
        return buat('p', 'mb-0', `Pembayaran: ${jumlah} (${pembayaran.metode_pembayaran})`);
    }

    function kartu(p) {
        const jadwal = p.jadwal_kelas;
        const status = LABEL_STATUS[p.status] || { teks: p.status, kelas: 'text-bg-secondary' };

        const kolom = buat('div', 'col-md-6 col-lg-4');
        const card = buat('div', 'card h-100');
        const isi = buat('div', 'card-body d-flex flex-column');

        isi.appendChild(buat('h2', 'h6', jadwal ? jadwal.nama_kelas : '-'));
        isi.appendChild(buat('p', 'text-muted mb-1', jadwal && jadwal.kursus ? jadwal.kursus.nama_kursus : '-'));

        if (jadwal) {
            isi.appendChild(buat('p', 'mb-1', `${jadwal.hari}, ${potongJam(jadwal.jam_mulai)} - ${potongJam(jadwal.jam_selesai)}`));
        }

        isi.appendChild(buat('p', 'mb-2', `Terdaftar: ${formatTanggal(p.tanggal_daftar)}`));
        isi.appendChild(buat('p', 'text-muted small mb-1', `No. pendaftaran: ${p.id}`));
        isi.appendChild(buat('span', `badge ${status.kelas} align-self-start mb-3`, status.teks));
        isi.appendChild(barisPembayaran(p.pembayaran));

        card.appendChild(isi);
        kolom.appendChild(card);

        return kolom;
    }

    async function muat() {
        tampilkan('memuat');

        try {
            const respons = await Api.get('/api/pendaftaran');

            el.daftar.innerHTML = '';
            respons.data.forEach((p) => el.daftar.appendChild(kartu(p)));

            tampilkan(respons.data.length === 0 ? 'kosong' : 'daftar');
        } catch (galat) {
            el.pesanGagal.textContent = pesanGalat(galat);
            tampilkan('gagal');
        }
    }

    el.cobaLagi.addEventListener('click', muat);
    muat();
})();