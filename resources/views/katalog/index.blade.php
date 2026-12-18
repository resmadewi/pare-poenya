@extends('layouts.app')

@section('judul', 'Katalog')

@section('isi')
    @php
        $nilaiMulai = $rentang ? $rentang['mulai']->format('Y-m-d\TH:i') : '';
        $nilaiSelesai = $rentang ? $rentang['selesai']->format('Y-m-d\TH:i') : '';
        $hari = $rentang
            ? max(1, (int) ceil(abs($rentang['mulai']->diffInMinutes($rentang['selesai'])) / 1440))
            : 0;
    @endphp

    <h1 style="font-size: 32px; margin: 36px 0 20px;">Katalog Alat</h1>

    <form method="GET" action="{{ route('katalog.index') }}" class="kartu filter-tanggal">
        <div class="form-grup">
            <label for="mulai">Tanggal mulai</label>
            <input type="datetime-local" id="mulai" name="mulai" value="{{ old('mulai', $nilaiMulai) }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
            @error('mulai')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-grup">
            <label for="selesai">Tanggal selesai</label>
            <input type="datetime-local" id="selesai" name="selesai" value="{{ old('selesai', $nilaiSelesai) }}" min="{{ now()->format('Y-m-d\TH:i') }}" required>
            @error('selesai')
                <div class="galat">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-utama">Cek Ketersediaan</button>
    </form>

    @if ($rentang)
        <div class="info-rentang" style="margin-top: 16px;">
            <span>
                Rentang sewa: <strong>{{ $rentang['mulai']->format('d/m/Y H:i') }}</strong>
                sampai <strong>{{ $rentang['selesai']->format('d/m/Y H:i') }}</strong>
                ({{ $hari }} hari)
            </span>
            <a href="{{ route('katalog.reset') }}">Hapus rentang</a>
        </div>
    @else
        <p class="petunjuk" style="margin-top: 16px;">Pilih tanggal mulai dan selesai untuk melihat ketersediaan dan menambahkan alat ke pesanan.</p>
    @endif

    @if ($daftar->isEmpty())
        <p class="petunjuk">Belum ada alat yang tersedia.</p>
    @else
        <div class="grid-alat grid-katalog">
            @foreach ($daftar as $item)
                <div class="kartu alat">
                    <div class="foto">Foto</div>
                    <h3>{{ $item->nama_jenis }}</h3>
                    <div class="alat-info">
                        @if ($rentang)
                            <span class="chip">Tersedia: {{ $item->tersedia }}</span>
                        @else
                            <span class="chip">Stok: {{ $item->stok }}</span>
                        @endif
                        <span>Rp {{ number_format($item->tarif_per_hari, 0, ',', '.') }}/hari</span>
                    </div>

                    <div class="tombol-kartu">
                        <a href="{{ route('katalog.show', $item) }}" class="btn btn-garis btn-blok">Lihat detail</a>

                        @if (! $rentang)
                            <button type="button" class="btn btn-utama btn-blok" disabled>Tambah ke Pesanan</button>
                        @elseif ($item->tersedia < 1)
                            <button type="button" class="btn btn-utama btn-blok" disabled>Tidak tersedia</button>
                        @else
                            <form method="POST" action="{{ url('/keranjang') }}">
                                @csrf
                                <input type="hidden" name="id_jenis_alat" value="{{ $item->id_jenis_alat }}">
                                <button type="submit" class="btn btn-utama btn-blok">Tambah ke Pesanan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection