<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="{{ route('dashboard') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <h4 class="mb-3">Verifikasi Pembayaran</h4>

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
                <tr><th>Peserta</th><th>Kelas</th><th>Tanggal Daftar</th><th>Catat Pembayaran</th></tr>
            </thead>
            <tbody>
            @forelse ($pendaftarans as $p)
                <tr>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->jadwalKelas->nama_kelas }}</td>
                    <td>{{ $p->tanggal_daftar }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.pembayaran.store', $p) }}" class="d-flex gap-2">
                            @csrf
                            <input type="number" name="jumlah_bayar" class="form-control form-control-sm" placeholder="Jumlah" min="1" required>
                            <select name="metode_pembayaran" class="form-select form-select-sm">
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer</option>
                            </select>
                            <button class="btn btn-sm btn-success">Catat</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Tidak ada pendaftaran yang menunggu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>