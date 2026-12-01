<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Jadwal Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="{{ route('dashboard') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Jadwal Kelas</h4>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">+ Tambah Jadwal</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead>
                <tr><th>Kelas</th><th>Kursus</th><th>Instruktur</th><th>Hari</th><th>Jam</th><th>Kuota</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($jadwals as $j)
                <tr>
                    <td>{{ $j->nama_kelas }}</td>
                    <td>{{ $j->kursus->nama_kursus ?? $j->kursus->nama ?? $j->kursus->judul ?? ('#'.$j->kursus_id) }}</td>
                    <td>{{ $j->instruktur->name ?? '-' }}</td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
                    <td>{{ $j->kuota }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada jadwal kelas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>