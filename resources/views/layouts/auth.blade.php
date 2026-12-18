<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Pare Poenya Adventure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="auth">
        <section class="auth-kiri">
            <a href="{{ url('/') }}" class="brand">
                <span class="logo">PP</span>
                <span>Pare Poenya Adventure</span>
            </a>
            <h1>Sewa alat outdoor, mudah dan terjadwal</h1>
        </section>

        <section class="auth-kanan">
            <div class="auth-kartu">
                <div class="tab">
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'aktif' : '' }}">Masuk</a>
                    <a href="{{ route('registrasi') }}" class="{{ request()->routeIs('registrasi') ? 'aktif' : '' }}">Daftar</a>
                </div>

                @yield('isi')
            </div>
        </section>
    </div>
        <script>
        const ikonMata = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
        const ikonMataCoret = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

        document.querySelectorAll('input[type="password"]').forEach(function (input) {
            const bungkus = document.createElement('div');
            bungkus.className = 'pw';
            input.parentNode.insertBefore(bungkus, input);
            bungkus.appendChild(input);

            const tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'pw-tombol';
            tombol.setAttribute('aria-label', 'Tampilkan password');
            tombol.innerHTML = ikonMata;

            tombol.addEventListener('click', function () {
                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                tombol.innerHTML = tampil ? ikonMataCoret : ikonMata;
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            });

            bungkus.appendChild(tombol);
        });
    </script>
</body>
</html>