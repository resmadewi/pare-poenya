@extends('layouts.auth')

@section('judul', 'Daftar')

@section('isi')
    <form method="POST" action="{{ route('registrasi') }}">
        @csrf

        <div class="form-grup">
            <label for="nama_lengkap">Nama lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" autofocus required>
            @error('nama_lengkap')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required>
            @error('username')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grup">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grup">
            <label for="no_whatsapp">No. WhatsApp</label>
            <input type="text" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx" required>
            @error('no_whatsapp')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-utama btn-blok">Daftar</button>
    </form>

    <p class="auth-bawah">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection