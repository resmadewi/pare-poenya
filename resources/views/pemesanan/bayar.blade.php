@extends('layouts.app')

@section('judul', 'Status Pesanan')

@section('isi')
    <div class="kartu" style="padding: 24px; max-width: 520px; margin: 32px auto; text-align: center;">
        <div class="panel-judul" style="margin-bottom: 12px;">Pesanan #{{ $pesanan->id_pesanan }}</div>

        @if ($pembayaran && $pembayaran->status === 'Berhasil')
            <div class="alert alert-sukses">Pembayaran {{ $pembayaran->jenis }} berhasil. Pesanan Anda terkonfirmasi.</div>
        @elseif ($pesanan->status === 'Dibatalkan')
            <div class="alert alert-galat">Pesanan dibatalkan karena pembayaran gagal atau melewati batas waktu.</div>
        @else
            <div class="alert">Menunggu pembayaran. Selesaikan pembayaran sebelum {{ $pesanan->batas_pembayaran->format('d/m/Y H:i') }}.</div>
            <a href="{{ route('pemesanan.bayar.form', $pesanan) }}" class="btn btn-utama btn-blok" style="margin-top: 14px;">Lanjut Bayar</a>
        @endif

        <div class="ringkas-baris" style="margin-top: 14px;">
            <span>Status pesanan</span>
            <span>{{ $pesanan->status }}</span>
        </div>

        <a href="{{ route('katalog.index') }}" class="tautan-oranye" style="display: inline-block; margin-top: 16px;">Kembali ke katalog</a>
    </div>
@endsection