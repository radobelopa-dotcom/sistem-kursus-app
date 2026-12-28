<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h4>Halo, {{ auth()->user()->name }}</h4>
    <p>Role: {{ auth()->user()->role ?? 'belum diatur' }}</p>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (auth()->user()->role === 'peserta')
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary mb-3">Daftar Kelas</a>
    @endif
    @if (auth()->user()->role === 'instruktur')
        <a href="{{ route('instruktur.kelas.index') }}" class="btn btn-primary mb-3">Kelas Saya</a>
    @endif
    @if (auth()->user()->role === 'admin')
        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-success mb-3">Verifikasi Pembayaran</a>
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-primary mb-3">Kelola Jadwal Kelas</a>
        <a href="{{ route('admin.kursus.index') }}" class="btn btn-outline-primary mb-3">Kelola Kursus</a>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-primary mb-3">Kelola Kategori</a>
    @endif

    @if (auth()->user()->role === 'peserta')
        @php
            $saya = \App\Models\Pendaftaran::with('jadwalKelas')->where('user_id', auth()->id())->get();
        @endphp
        <h6>Pendaftaran Saya</h6>
        <ul>
            @forelse ($saya as $s)
                <li>{{ $s->jadwalKelas->nama_kelas }}: <strong>{{ $s->status }}</strong></li>
            @empty
                <li>Belum ada pendaftaran.</li>
            @endforelse
        </ul>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger">Logout</button>
    </form>
</div>
</body>
</html>