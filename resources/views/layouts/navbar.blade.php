@php
    $user = auth()->user();
@endphp

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Kursus Bahasa Inggris</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuUtama" aria-controls="menuUtama"
                aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                                @if ($user->role === 'peserta')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pendaftaran-saya.*') ? 'active' : '' }}"
                           href="{{ route('pendaftaran-saya.index') }}">Pendaftaran Saya</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}"
                           href="{{ route('pendaftaran.create') }}">Daftar Kelas</a>
                    </li>
                @endif

                @if ($user->role === 'instruktur')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('instruktur.*') ? 'active' : '' }}"
                           href="{{ route('instruktur.kelas.index') }}">Kelas Saya</a>
                    </li>
                @endif

                @if ($user->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}"
                           href="{{ route('admin.pembayaran.index') }}">Pembayaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}"
                           href="{{ route('admin.jadwal.index') }}">Jadwal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.kursus.*') ? 'active' : '' }}"
                           href="{{ route('admin.kursus.index') }}">Kursus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
                           href="{{ route('admin.kategori.index') }}">Kategori</a>
                    </li>
                @endif
            </ul>

            <span class="navbar-text me-3">
                {{ $user->name }}
                <span class="badge text-bg-secondary">{{ $user->role }}</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>