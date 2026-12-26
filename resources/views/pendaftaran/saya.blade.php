@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
    <h1 class="h4 mb-3">Pendaftaran Saya</h1>

    <div id="status-memuat" class="text-center py-5">
        <div class="spinner-border" role="status"></div>
        <p class="mt-2 text-muted mb-0">Memuat pendaftaran Anda...</p>
    </div>

    <div id="status-gagal" class="alert alert-danger d-none">
        <span id="pesan-gagal"></span>
        <button type="button" id="tombol-coba-lagi" class="btn btn-sm btn-outline-danger ms-2">Coba lagi</button>
    </div>

    <div id="status-kosong" class="d-none">
        <p class="text-muted">Anda belum mendaftar ke kelas mana pun.</p>
        <a href="{{ route('pendaftaran.create') }}" class="btn btn-primary">Lihat Daftar Kelas</a>
    </div>

    <div id="daftar-pendaftaran" class="row g-3 d-none"></div>
@endsection

@push('scripts')
    <script src="{{ asset('js/api.js') }}"></script>
    <script src="{{ asset('js/pendaftaran-saya.js') }}"></script>
@endpush