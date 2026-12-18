<?php

namespace App\Services;

use App\Models\Pembayaran;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function urlSnapJs(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function buatSnapToken(Pembayaran $pembayaran): string
    {
        $pesanan = $pembayaran->pesanan;
        $pengguna = $pesanan->pengguna;

        $orderId = 'PP-' . $pesanan->id_pesanan . '-' . time();
        $pembayaran->update(['id_transaksi_midtrans' => $orderId]);

        $jumlah = (int) round((float) $pembayaran->jumlah);
        $sisaMenit = (int) floor(now()->diffInMinutes($pesanan->batas_pembayaran, false));

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $jumlah,
            ],
            'item_details' => [[
                'id' => 'PESANAN-' . $pesanan->id_pesanan,
                'price' => $jumlah,
                'quantity' => 1,
                'name' => 'Sewa alat outdoor (' . $pembayaran->jenis . ')',
            ]],
            'customer_details' => [
                'first_name' => $pengguna->nama_lengkap,
                'email' => $pengguna->email,
                'phone' => $pengguna->no_whatsapp,
            ],
            'expiry' => [
                'unit' => 'minutes',
                'duration' => max(1, $sisaMenit),
            ],
        ]);
    }

    public function cekStatus(string $orderId): ?object
    {
        try {
            return Transaction::status($orderId);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function sinkron(string $orderId, string $transaksi, ?string $fraud = null, ?string $tipe = null): void
    {
        $pembayaran = Pembayaran::where('id_transaksi_midtrans', $orderId)->first();

        if (! $pembayaran || $pembayaran->status === 'Berhasil') {
            return;
        }

        $pesanan = $pembayaran->pesanan;

        if ($transaksi === 'settlement' || ($transaksi === 'capture' && $fraud === 'accept')) {
            $pembayaran->update([
                'status' => 'Berhasil',
                'metode' => $tipe ?: $pembayaran->metode,
                'waktu_bayar' => now(),
            ]);
            $pesanan->update(['status' => 'Terkonfirmasi']);
        } elseif (in_array($transaksi, ['expire', 'cancel', 'deny'], true)) {
            $pembayaran->update(['status' => 'Gagal']);
            if ($pesanan->status === 'Menunggu Pembayaran') {
                $pesanan->update(['status' => 'Dibatalkan']);
            }
        } else {
            $pembayaran->update(['metode' => $tipe ?: $pembayaran->metode]);
        }
    }
}