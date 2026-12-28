@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
    <h1 class="h4 mb-3">Verifikasi Pembayaran</h1>

    @forelse ($pendaftarans as $p)
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h6 mb-1">{{ $p->user->name }}</h2>
                <p class="text-muted mb-3">{{ $p->jadwalKelas->nama_kelas }} &middot; Daftar: {{ $p->tanggal_daftar }}</p>

                <form method="POST" action="{{ route('admin.pembayaran.store', $p) }}" class="row g-2">
                    @csrf
                    <div class="col-12 col-md-5">
                        <input type="number" name="jumlah_bayar" class="form-control" placeholder="Jumlah" aria-label="Jumlah bayar" min="1" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <select name="metode_pembayaran" class="form-select" aria-label="Metode pembayaran">
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <button class="btn btn-success w-100">Catat</button>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <p class="text-muted">Tidak ada pendaftaran yang menunggu.</p>
    @endforelse
@endsection
