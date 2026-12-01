<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $jadwal ? 'Edit' : 'Tambah' }} Jadwal Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:640px">
    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-link px-0">&larr; Kembali</a>
    <h4 class="mb-3">{{ $jadwal ? 'Edit' : 'Tambah' }} Jadwal Kelas</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $jadwal ? route('admin.jadwal.update', $jadwal) : route('admin.jadwal.store') }}">
        @csrf
        @if ($jadwal) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Kursus</label>
            <select name="kursus_id" class="form-select">
                <option value="">-- pilih --</option>
                @foreach ($kursuses as $k)
                    <option value="{{ $k->id }}" @selected(old('kursus_id', $jadwal->kursus_id ?? null) == $k->id)>
                        {{ $k->nama_kursus ?? $k->nama ?? $k->judul ?? ('#'.$k->id) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Instruktur</label>
            <select name="instruktur_id" class="form-select">
                <option value="">-- pilih --</option>
                @foreach ($instrukturs as $i)
                    <option value="{{ $i->id }}" @selected(old('instruktur_id', $jadwal->instruktur_id ?? null) == $i->id)>
                        {{ $i->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Kelas</label>
            <input type="text" name="nama_kelas" class="form-control" value="{{ old('nama_kelas', $jadwal->nama_kelas ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Hari</label>
            <input type="text" name="hari" class="form-control" placeholder="Contoh: Senin & Rabu" value="{{ old('hari', $jadwal->hari ?? '') }}">
        </div>

        <div class="row">
            <div class="col mb-3">
                <label class="form-label">Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', $jadwal ? substr($jadwal->jam_mulai, 0, 5) : '') }}">
            </div>
            <div class="col mb-3">
                <label class="form-label">Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai', $jadwal ? substr($jadwal->jam_selesai, 0, 5) : '') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Kuota</label>
            <input type="number" name="kuota" min="0" class="form-control" value="{{ old('kuota', $jadwal->kuota ?? 20) }}">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>