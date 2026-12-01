<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kursus ? 'Edit' : 'Tambah' }} Kursus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@php
    $statusSaatIni = old('status', $kursus->status ?? 'aktif');
    $opsiStatus = array_values(array_unique(array_filter(['aktif', 'nonaktif', $statusSaatIni])));
@endphp
<div class="container py-4" style="max-width:640px">
    <a href="{{ route('admin.kursus.index') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <h4 class="mb-3">{{ $kursus ? 'Edit' : 'Tambah' }} Kursus</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $kursus ? route('admin.kursus.update', $kursus) : route('admin.kursus.store') }}">
        @csrf
        @if ($kursus) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Nama Kursus</label>
            <input type="text" name="nama_kursus" class="form-control" value="{{ old('nama_kursus', $kursus->nama_kursus ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_kursus_id" class="form-select">
                <option value="">-- tanpa kategori --</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected(old('kategori_kursus_id', $kursus->kategori_kursus_id ?? null) == $kat->id)>
                        {{ $kat->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kursus->deskripsi ?? '') }}</textarea>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" min="0" step="1000" class="form-control" value="{{ old('harga', isset($kursus) ? (int) $kursus->harga : '') }}">
            </div>
            <div class="col mb-3">
                <label class="form-label">Durasi (minggu)</label>
                <input type="number" name="durasi_minggu" min="1" class="form-control" value="{{ old('durasi_minggu', $kursus->durasi_minggu ?? '') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach ($opsiStatus as $opsi)
                    <option value="{{ $opsi }}" @selected($statusSaatIni === $opsi)>{{ $opsi }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>