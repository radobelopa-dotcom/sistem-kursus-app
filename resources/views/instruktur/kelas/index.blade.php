<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelas Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1 class="h4 mb-3">Kelas Saya</h1>
    <a href="{{ route('dashboard') }}" class="btn btn-link px-0 mb-3">&larr; Kembali</a>

    @forelse ($jadwals as $jadwal)
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h6">
                    {{ $jadwal->nama_kelas }}
                    <small class="text-muted">({{ $jadwal->kursus->nama_kursus }})</small>
                </h2>
                <p class="mb-2 text-muted">
                    {{ $jadwal->hari }}, {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                    &middot; {{ $jadwal->pendaftarans->count() }}/{{ $jadwal->kuota }} peserta
                </p>
                <ul class="mb-0">
                    @forelse ($jadwal->pendaftarans as $pendaftaran)
                        <li>{{ $pendaftaran->user->name }}</li>
                    @empty
                        <li class="text-muted">Belum ada peserta terverifikasi.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @empty
        <p class="text-muted">Anda belum mengampu kelas.</p>
    @endforelse
</div>
</body>
</html>