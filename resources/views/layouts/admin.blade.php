<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Admin Pare Poenya Adventure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="admin">
        <aside class="sisi">
            <a href="{{ url('/admin') }}" class="brand">
                <span class="logo">PP</span>
                <span>Admin</span>
            </a>

            <nav class="sisi-menu">
                <a href="{{ url('/admin') }}" class="{{ request()->is('admin') ? 'aktif' : '' }}">Dashboard</a>
                <a href="{{ url('/admin/pesanan') }}" class="{{ request()->is('admin/pesanan*') ? 'aktif' : '' }}">Pesanan</a>
                <a href="{{ url('/admin/pengambilan') }}" class="{{ request()->is('admin/pengambilan*') ? 'aktif' : '' }}">Pengambilan Alat</a>
                <a href="{{ url('/admin/pengembalian') }}" class="{{ request()->is('admin/pengembalian*') ? 'aktif' : '' }}">Pengembalian dan Denda</a>
                <a href="{{ url('/admin/jenis-alat') }}" class="{{ request()->is('admin/jenis-alat*') ? 'aktif' : '' }}">Jenis Alat</a>
                <a href="{{ url('/admin/pelanggan') }}" class="{{ request()->is('admin/pelanggan*') ? 'aktif' : '' }}">Pelanggan</a>
            </nav>

            <div class="sisi-bawah">
                <div class="nama">{{ auth()->user()->nama_lengkap }}</div>
                <a href="{{ url('/') }}" class="btn btn-putih btn-kecil btn-blok">Lihat Situs</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-utama btn-kecil btn-blok">Keluar</button>
                </form>
            </div>
        </aside>

        <main class="admin-isi">
            @if (session('sukses'))
                <div class="alert alert-sukses">{{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="alert alert-galat">{{ session('galat') }}</div>
            @endif

            @yield('isi')
        </main>
    </div>
</body>
</html>