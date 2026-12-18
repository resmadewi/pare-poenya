@extends('layouts.admin')

@section('judul', 'Dashboard')

@section('isi')
    @php
        $jumlahJenis = \App\Models\JenisAlat::count();
        $jumlahPelanggan = \App\Models\Pengguna::where('peran', 'Pelanggan')->count();
        $pesananAktif = \App\Models\Pesanan::whereIn('status', ['Terkonfirmasi', 'Sedang Disewa'])->count();
        $menungguBayar = \App\Models\Pesanan::where('status', 'Menunggu Pembayaran')->count();
    @endphp

    <div class="admin-judul">
        <h1>Dashboard</h1>
    </div>

    <div class="stat-grid">
        <div class="kartu stat">
            <div class="stat-label">Jenis Alat</div>
            <div class="stat-angka">{{ $jumlahJenis }}</div>
        </div>
        <div class="kartu stat">
            <div class="stat-label">Pelanggan</div>
            <div class="stat-angka">{{ $jumlahPelanggan }}</div>
        </div>
        <div class="kartu stat">
            <div class="stat-label">Pesanan Aktif</div>
            <div class="stat-angka">{{ $pesananAktif }}</div>
        </div>
        <div class="kartu stat">
            <div class="stat-label">Menunggu Pembayaran</div>
            <div class="stat-angka">{{ $menungguBayar }}</div>
        </div>
    </div>
@endsection