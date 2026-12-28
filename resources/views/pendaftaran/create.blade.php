@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
    <h1 class="h4 mb-3">Daftar Kelas</h1>

    <div id="notifikasi"></div>

    <div id="status-memuat" class="text-center py-5">
        <div class="spinner-border" role="status"></div>
        <p class="mt-2 text-muted mb-0">Memuat daftar kelas...</p>
    </div>

    <div id="status-gagal" class="alert alert-danger d-none">
        <span id="pesan-gagal"></span>
        <button type="button" id="tombol-coba-lagi" class="btn btn-sm btn-outline-danger ms-2">Coba lagi</button>
    </div>

    <p id="status-kosong" class="text-muted d-none">Belum ada kelas yang dibuka.</p>

    <div id="area-filter" class="input-group mb-3 d-none">
        <input type="search" id="cari-kelas" class="form-control" placeholder="Cari kelas, kursus, hari, atau instruktur" aria-label="Cari kelas">
        <button type="button" id="hapus-filter" class="btn btn-outline-secondary">Hapus filter</button>
    </div>

    <p id="status-tidak-cocok" class="text-muted d-none">Tidak ada kelas yang cocok dengan pencarian.</p>

    <div id="daftar-kelas" class="row g-3 d-none"></div>
@endsection

@push('scripts')
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/daftar-kelas.js') }}"></script>
@endpush