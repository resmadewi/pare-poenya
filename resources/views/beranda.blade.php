@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    <section class="hero">
        <div>
            <h1>Sewa perlengkapan outdoor dengan mudah</h1>
            <div class="hero-aksi">
                <a href="{{ url('/katalog') }}" class="btn btn-utama">Lihat Katalog</a>
                <a href="#" class="btn btn-garis">Cara Menyewa</a>
            </div>
        </div>
        <div class="foto">Foto utama</div>
    </section>

    <div class="judul-bagian">
        <h2>Alat Pilihan</h2>
        <a href="{{ url('/katalog') }}" class="tautan-oranye">Lihat semua</a>
    </div>

    @if ($alat->isEmpty())
        <p style="margin-bottom: 48px; color: var(--teks-redup);">Belum ada alat yang tersedia.</p>
    @else
        <div class="grid-alat">
            @foreach ($alat as $item)
                <div class="kartu alat">
                    <div class="foto">Foto</div> 
                    <h3>{{ $item->nama_jenis }}</h3>
                    <div class="alat-info">
                        <span class="chip">Tersedia: {{ $item->stok }}</span>
                        <span>Rp {{ number_format($item->tarif_per_hari, 0, ',', '.') }}/hari</span>
                    </div>
                    <a href="{{ url('/katalog/' . $item->id_jenis_alat) }}" class="btn btn-garis btn-blok">Lihat detail</a>
                </div>
            @endforeach
        </div>
    @endif
@endsection