<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kursus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="{{ route('dashboard') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Kursus</h4>
        <a href="{{ route('admin.kursus.create') }}" class="btn btn-primary">+ Tambah Kursus</a>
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
                <tr><th>Nama Kursus</th><th>Kategori</th><th>Harga</th><th>Durasi</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($kursuses as $k)
                <tr>
                    <td>{{ $k->nama_kursus }}</td>
                    <td>{{ $k->kategoriKursus->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($k->harga, 0, ',', '.') }}</td>
                    <td>{{ $k->durasi_minggu }} minggu</td>
                    <td>{{ $k->status }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.kursus.edit', $k) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.kursus.destroy', $k) }}" onsubmit="return confirm('Hapus kursus ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada kursus.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>