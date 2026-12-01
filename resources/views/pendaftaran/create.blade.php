<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="{{ route('dashboard') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <h4 class="mb-3">Daftar Kelas</h4>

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
                <tr>
                    <th>Kelas</th><th>Instruktur</th><th>Hari</th>
                    <th>Jam</th><th>Kuota</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($jadwals as $j)
                <tr>
                    <td>{{ $j->nama_kelas }}</td>
                    <td>{{ $j->instruktur->name ?? '-' }}</td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                    <td>{{ $j->kuota }}</td>
                    <td>
                        <form method="POST" action="{{ route('pendaftaran.store') }}">
                            @csrf
                            <input type="hidden" name="jadwal_kelas_id" value="{{ $j->id }}">
                            <button class="btn btn-sm btn-primary">Daftar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada jadwal kelas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>