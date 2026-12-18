@extends('layouts.auth')

@section('judul', 'Masuk')

@section('isi')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" autofocus required>
            @error('username')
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

        <button type="submit" class="btn btn-utama btn-blok">Masuk</button>
    </form>

    <p class="auth-bawah">Belum punya akun? <a href="{{ route('registrasi') }}">Daftar</a></p>
@endsection