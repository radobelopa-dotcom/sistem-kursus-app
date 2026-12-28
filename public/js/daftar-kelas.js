(function () {
    const el = {
        memuat: document.getElementById('status-memuat'),
        gagal: document.getElementById('status-gagal'),
        pesanGagal: document.getElementById('pesan-gagal'),
        kosong: document.getElementById('status-kosong'),
        daftar: document.getElementById('daftar-kelas'),
        notifikasi: document.getElementById('notifikasi'),
        cobaLagi: document.getElementById('tombol-coba-lagi'),
        areaFilter: document.getElementById('area-filter'),
        cari: document.getElementById('cari-kelas'),
        hapusFilter: document.getElementById('hapus-filter'),
        tidakCocok: document.getElementById('status-tidak-cocok'),
    };

    let sudahDaftar = new Set();

    function tampilkan(keadaan) {
        el.memuat.classList.toggle('d-none', keadaan !== 'memuat');
        el.gagal.classList.toggle('d-none', keadaan !== 'gagal');
        el.kosong.classList.toggle('d-none', keadaan !== 'kosong');
        el.daftar.classList.toggle('d-none', keadaan !== 'daftar');
        el.areaFilter.classList.toggle('d-none', keadaan !== 'daftar');
        el.tidakCocok.classList.add('d-none');
    }

    // Menyembunyikan kartu yang tidak cocok, tanpa meminta data lagi ke server.
    function saring() {
        const kata = el.cari.value.trim().toLowerCase();
        let jumlahCocok = 0;

        Array.from(el.daftar.children).forEach((kolom) => {
            const cocok = kolom.dataset.cari.includes(kata);
            kolom.classList.toggle('d-none', !cocok);
            if (cocok) jumlahCocok++;
        });

        el.tidakCocok.classList.toggle('d-none', el.daftar.children.length === 0 || jumlahCocok > 0);
    }

    function buat(tag, kelas, teks) {
        const node = document.createElement(tag);
        if (kelas) node.className = kelas;
        if (teks !== undefined) node.textContent = teks;
        return node;
    }

    function pesan(jenis, teks) {
        el.notifikasi.innerHTML = '';
        el.notifikasi.appendChild(buat('div', `alert alert-${jenis}`, teks));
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

    async function daftar(jadwal, tombol) {
        tombol.disabled = true;
        tombol.textContent = 'Mendaftar...';

        try {
            await Api.post('/api/pendaftaran', { jadwal_kelas_id: jadwal.id });
            sudahDaftar.add(jadwal.id);
            pesan('success', `Pendaftaran ke ${jadwal.nama_kelas} berhasil. Menunggu verifikasi pembayaran.`);
            tombol.textContent = 'Sudah terdaftar';
            tombol.className = 'btn btn-outline-secondary mt-auto';
        } catch (galat) {
            pesan('danger', pesanGalat(galat));
            tombol.disabled = false;
            tombol.textContent = 'Daftar';
        }
    }

    function kartu(jadwal) {
        const kolom = buat('div', 'col-md-6 col-lg-4');
        const card = buat('div', 'card h-100');
        const isi = buat('div', 'card-body d-flex flex-column');

        kolom.dataset.cari = [
            jadwal.nama_kelas,
            jadwal.kursus ? jadwal.kursus.nama_kursus : '',
            jadwal.hari,
            jadwal.instruktur ? jadwal.instruktur.name : '',
        ].join(' ').toLowerCase();

        isi.appendChild(buat('h2', 'h6', jadwal.nama_kelas));
        isi.appendChild(buat('p', 'text-muted mb-1', jadwal.kursus ? jadwal.kursus.nama_kursus : '-'));
        isi.appendChild(buat('p', 'mb-1', `${jadwal.hari}, ${potongJam(jadwal.jam_mulai)} - ${potongJam(jadwal.jam_selesai)}`));
        isi.appendChild(buat('p', 'mb-2', `Instruktur: ${jadwal.instruktur ? jadwal.instruktur.name : '-'}`));

        const penuh = jadwal.sisa_kuota <= 0;
        isi.appendChild(buat(
            'span',
            `badge ${penuh ? 'text-bg-danger' : 'text-bg-success'} align-self-start mb-3`,
            penuh ? 'Kuota penuh' : `Sisa kuota: ${jadwal.sisa_kuota}`
        ));

        const tombol = buat('button', 'btn btn-primary mt-auto', 'Daftar');
        tombol.type = 'button';

        if (sudahDaftar.has(jadwal.id)) {
            tombol.textContent = 'Sudah terdaftar';
            tombol.className = 'btn btn-outline-secondary mt-auto';
            tombol.disabled = true;
        } else if (penuh) {
            tombol.textContent = 'Kuota penuh';
            tombol.className = 'btn btn-outline-secondary mt-auto';
            tombol.disabled = true;
        } else {
            tombol.addEventListener('click', () => daftar(jadwal, tombol));
        }

        isi.appendChild(tombol);
        card.appendChild(isi);
        kolom.appendChild(card);

        return kolom;
    }

    async function muat() {
        tampilkan('memuat');
        el.notifikasi.innerHTML = '';

        try {
            const [jadwal, pendaftaran] = await Promise.all([
                Api.get('/api/jadwal'),
                Api.get('/api/pendaftaran'),
            ]);

            sudahDaftar = new Set(pendaftaran.data.map((p) => p.jadwal_kelas_id));

            el.daftar.innerHTML = '';
            jadwal.data.forEach((j) => el.daftar.appendChild(kartu(j)));

            tampilkan(jadwal.data.length === 0 ? 'kosong' : 'daftar');
            saring();
        } catch (galat) {
            el.pesanGagal.textContent = pesanGalat(galat);
            tampilkan('gagal');
        }
    }

    el.cobaLagi.addEventListener('click', muat);
    el.cari.addEventListener('input', saring);
    el.hapusFilter.addEventListener('click', () => {
        el.cari.value = '';
        saring();
        el.cari.focus();
    });
    muat();
})();