<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') - Pare Poenya Adventure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="nav">
        <div class="container nav-isi">
            <a href="{{ url('/') }}" class="brand">
                <span class="logo">PP</span>
                <span>Pare Poenya Adventure</span>
            </a>

            <nav class="nav-menu">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'aktif' : '' }}">Beranda</a>
                <a href="{{ url('/katalog') }}" class="{{ request()->is('katalog*') ? 'aktif' : '' }}">Katalog</a>
                <a href="{{ url('/pesanan') }}" class="{{ request()->is('pesanan*') ? 'aktif' : '' }}">Pesanan Saya</a>
            </nav>

            <div class="nav-aksi">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ url('/admin') }}" class="btn btn-putih btn-kecil">Dashboard Admin</a>
                    @endif
                    <span class="nav-nama">{{ auth()->user()->nama_lengkap }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-utama btn-kecil">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-putih">Masuk</a>
                    <a href="{{ route('registrasi') }}" class="btn btn-utama">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container">
        @if (session('sukses'))
            <div class="alert alert-sukses" style="margin-top: 20px;">{{ session('sukses') }}</div>
        @endif
        @if (session('galat'))
            <div class="alert alert-galat" style="margin-top: 20px;">{{ session('galat') }}</div>
        @endif

        @yield('isi')
    </main>

    <footer class="footer">
        Pare Poenya Adventure &middot; Jl. Asparaga No. 75, Tulungrejo, Pare, Kediri
    </footer>
</body>
</html>