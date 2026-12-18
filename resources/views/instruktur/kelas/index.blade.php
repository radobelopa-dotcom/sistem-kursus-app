@extends('layouts.app')

@section('title', 'Kelas Saya')

@section('content')
    <h1 class="h4 mb-3">Kelas Saya</h1>

    @forelse ($jadwals as $jadwal)
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h6">
                    {{ $jadwal->nama_kelas }}
                    <small class="text-muted">({{ $jadwal->kursus->nama_kursus }})</small>
                </h2>
                <p class="mb-2 text-muted">
                    {{ $jadwal->hari }}, {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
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
@endsection