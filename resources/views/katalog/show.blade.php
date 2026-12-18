@extends('layouts.app')

@section('judul', $jenis->nama_jenis)

@section('isi')
    @php
        $nilaiMulai = $rentang ? $rentang['mulai']->format('Y-m-d\TH:i') : '';
        $nilaiSelesai = $rentang ? $rentang['selesai']->format('Y-m-d\TH:i') : '';
        $hari = $rentang
            ? max(1, (int) ceil(abs($rentang['mulai']->diffInMinutes($rentang['selesai'])) / 1440))
            : 0;
    @endphp

    <a href="{{ route('katalog.index') }}" class="kembali">&larr; Kembali ke katalog</a>

    <div class="detail-alat" style="padding-top: 20px;">
        <div class="foto">Foto</div>

        <div>
            <h1>{{ $jenis->nama_jenis }}</h1>
            <div class="harga-besar">Rp {{ number_format($jenis->tarif_per_hari, 0, ',', '.') }}/hari</div>

            @if ($rentang)
                <span class="chip">Tersedia: {{ $tersedia }}</span>
            @else
                <span class="chip">Stok: {{ $jenis->stok }}</span>
            @endif

            @if ($jenis->deskripsi)
                <p class="deskripsi">{{ $jenis->deskripsi }}</p>
            @endif

            @if ($jenis->detailAlat->isNotEmpty())
                <dl class="daftar-detail" style="margin-top: 18px;">
                    @foreach ($jenis->detailAlat as $detail)
                        <div>
                            <dt>{{ $detail->nama_detail }}</dt>
                            <dd>{{ $detail->nilai }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <form method="GET" action="{{ route('katalog.show', $jenis) }}" style="margin-top: 22px;">
                <div class="baris-tanggal">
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
                </div>
                <button type="submit" class="btn btn-garis btn-blok">Cek Ketersediaan</button>
            </form>

            @if ($rentang)
                <div class="info-rentang" style="margin-top: 14px; margin-bottom: 0;">
                    <span>
                        {{ $rentang['mulai']->format('d/m/Y H:i') }} sampai {{ $rentang['selesai']->format('d/m/Y H:i') }}
                        ({{ $hari }} hari)
                    </span>
                    <a href="{{ route('katalog.reset') }}">Hapus rentang</a>
                </div>
            @endif

            <div style="margin-top: 14px;">
                @if (! $rentang)
                    <button type="button" class="btn btn-utama btn-blok" disabled>Tambah ke Pesanan</button>
                @elseif ($tersedia < 1)
                    <button type="button" class="btn btn-utama btn-blok" disabled>Tidak tersedia pada rentang ini</button>
                @else
                    <form method="POST" action="{{ url('/keranjang') }}">
                        @csrf
                        <input type="hidden" name="id_jenis_alat" value="{{ $jenis->id_jenis_alat }}">
                        <button type="submit" class="btn btn-utama btn-blok">Tambah ke Pesanan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection