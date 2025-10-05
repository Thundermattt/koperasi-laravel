<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Koperasi</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

    {{-- Tampilkan navbar hanya jika user sudah login --}}
    @if (session('user'))
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            {{-- Judul & Link Dashboard --}}
            <a class="navbar-brand" 
               href="{{ session('level') == 'manager' ? url('/manager/dashboard') : url('/petugas/dashboard') }}">
                Koperasi App
            </a>

            {{-- Toggle button untuk mobile --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">

                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('petugas/dashboard') || request()->is('manager/dashboard') ? 'active' : '' }}" 
                           href="{{ session('level') == 'manager' ? url('/manager/dashboard') : url('/petugas/dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    {{-- Menu untuk Petugas --}}
                    @if (session('level') == 'petugas')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('petugas/customers*') ? 'active' : '' }}" href="{{ url('/petugas/customers') }}">Customer</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('petugas/items*') ? 'active' : '' }}" href="{{ url('/petugas/items') }}">Item</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('petugas/sales*') ? 'active' : '' }}" href="{{ url('/petugas/sales') }}">Sales</a>
                        </li>
                        {{-- Tombol Laporan --}}
                        <!-- <li class="nav-item">
                            <a class="nav-link {{ request()->is('petugas/laporan*') ? 'active' : '' }}" href="{{ url('/petugas/laporan') }}">Laporan</a>
                        </li> -->
                    @endif

                    {{-- Menu untuk Manager --}}
                    @if (session('level') == 'manager')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('manager/transactions*') ? 'active' : '' }}" href="{{ url('/manager/transactions') }}">Transaction</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('manager/users*') ? 'active' : '' }}" href="{{ route('users.index') }}">Kelola Akun</a>
                        </li>
                    @endif

                </ul>
        
                {{-- User info & Logout --}}
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text text-white me-3">
                            {{ session('user')->nama_user }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endif

    {{-- Konten Halaman --}}
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
