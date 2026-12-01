<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $kategori ? 'Edit' : 'Tambah' }} Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:640px">
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <h4 class="mb-3">{{ $kategori ? 'Edit' : 'Tambah' }} Kategori</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $kategori ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
        @csrf
        @if ($kategori) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $kategori->nama ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>