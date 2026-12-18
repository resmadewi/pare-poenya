<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\JenisAlat;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    public function index()
    {
        return view('pemesanan.index', $this->rangkuman());
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'id_jenis_alat' => 'required|integer|exists:jenis_alat,id_jenis_alat',
        ]);

        $rentang = $this->rentang();

        if (! $rentang) {
            return redirect()
                ->route('katalog.index')
                ->with('galat', 'Pilih tanggal mulai dan selesai terlebih dahulu.');
        }

        $jenis = JenisAlat::findOrFail($data['id_jenis_alat']);
        $keranjang = session('keranjang', []);
        $id = $jenis->id_jenis_alat;
        $jumlah = ($keranjang[$id] ?? 0) + 1;
        $tersedia = $jenis->jumlahTersedia($rentang['mulai'], $rentang['selesai']);

        if ($jumlah > $tersedia) {
            return back()->with('galat', 'Jumlah ' . $jenis->nama_jenis . ' melebihi ketersediaan (' . $tersedia . ').');
        }

        $keranjang[$id] = $jumlah;
        session(['keranjang' => $keranjang]);

        return redirect()
            ->route('pemesanan.index')
            ->with('sukses', $jenis->nama_jenis . ' ditambahkan ke pesanan.');
    }

    public function ubah(Request $request, JenisAlat $jenisAlat)
    {
        $data = $request->validate([
            'jumlah' => 'required|integer|min:0|max:999',
        ]);

        $keranjang = session('keranjang', []);
        $id = $jenisAlat->id_jenis_alat;
        $jumlah = (int) $data['jumlah'];

        if (! isset($keranjang[$id])) {
            return redirect()->route('pemesanan.index');
        }

        if ($jumlah === 0) {
            unset($keranjang[$id]);
            session(['keranjang' => $keranjang]);

            return redirect()->route('pemesanan.index');
        }

        $rentang = $this->rentang();

        if ($rentang) {
            $tersedia = $jenisAlat->jumlahTersedia($rentang['mulai'], $rentang['selesai']);

            if ($jumlah > $tersedia) {
                return back()->with('galat', 'Jumlah ' . $jenisAlat->nama_jenis . ' melebihi ketersediaan (' . $tersedia . ').');
            }
        }

        $keranjang[$id] = $jumlah;
        session(['keranjang' => $keranjang]);

        return redirect()->route('pemesanan.index');
    }

    public function hapus(JenisAlat $jenisAlat)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$jenisAlat->id_jenis_alat]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('pemesanan.index');
    }

    private function rentang(): ?array
    {
        $simpan = session('rentang');

        if (! $simpan) {
            return null;
        }

        return [
            'mulai' => Carbon::parse($simpan['mulai']),
            'selesai' => Carbon::parse($simpan['selesai']),
        ];
    }
        public function bayar(Request $request)
    {
        $data = $request->validate([
            'jenis_pembayaran' => 'required|in:DP,Lunas',
        ]);

        $rentang = $this->rentang();

        if (! $rentang || ! session('keranjang')) {
            return redirect()->route('pemesanan.index')->with('galat', 'Pesanan masih kosong.');
        }

        $r = $this->rangkuman();

        foreach ($r['baris'] as $b) {
            if (! $b['cukup']) {
                return back()->with('galat', 'Jumlah ' . $b['jenis']->nama_jenis . ' melebihi ketersediaan.');
            }
        }

        $pesanan = DB::transaction(function () use ($data, $rentang, $r) {
            $pesanan = Pesanan::create([
                'id_pengguna' => Auth::id(),
                'tanggal_mulai' => $rentang['mulai'],
                'tanggal_selesai' => $rentang['selesai'],
                'total_sewa' => $r['total'],
                'nominal_dp' => $r['dp'],
                'status' => 'Menunggu Pembayaran',
                'batas_pembayaran' => now()->addHours(3),
            ]);

            foreach ($r['baris'] as $b) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_jenis_alat' => $b['jenis']->id_jenis_alat,
                    'jumlah' => $b['jumlah'],
                    'harga_sewa' => $b['jenis']->tarif_per_hari,
                    'subtotal' => $b['subtotal'],
                ]);
            }

            Pembayaran::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'jenis' => $data['jenis_pembayaran'],
                'metode' => 'Midtrans',
                'jumlah' => $data['jenis_pembayaran'] === 'Lunas' ? $r['total'] : $r['dp'],
                'status' => 'Menunggu',
            ]);

            return $pesanan;
        });

        session()->forget(['keranjang', 'rentang']);

        return redirect()->route('pemesanan.bayar.form', $pesanan);
    }

    public function formBayar(Pesanan $pesanan, MidtransService $midtrans)
    {
        abort_unless($pesanan->id_pengguna === Auth::id(), 403);

        if ($pesanan->status !== 'Menunggu Pembayaran') {
            return redirect()->route('pemesanan.selesai', $pesanan);
        }

        if ($pesanan->batas_pembayaran && $pesanan->batas_pembayaran->isPast()) {
            $pesanan->update(['status' => 'Dibatalkan']);

            return redirect()->route('pemesanan.selesai', $pesanan);
        }

        $pembayaran = $pesanan->pembayaran()->latest('id_pembayaran')->firstOrFail();
        $snapToken = $midtrans->buatSnapToken($pembayaran);

        return view('pemesanan.bayar', [
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'snapToken' => $snapToken,
            'clientKey' => config('services.midtrans.client_key'),
            'urlSnapJs' => $midtrans->urlSnapJs(),
        ]);
    }

    public function selesai(Pesanan $pesanan, MidtransService $midtrans)
    {
        abort_unless($pesanan->id_pengguna === Auth::id(), 403);

        $pembayaran = $pesanan->pembayaran()->latest('id_pembayaran')->first();

        if ($pembayaran && $pembayaran->status === 'Menunggu' && $pembayaran->id_transaksi_midtrans) {
            $status = $midtrans->cekStatus($pembayaran->id_transaksi_midtrans);

            if ($status) {
                $midtrans->sinkron(
                    $pembayaran->id_transaksi_midtrans,
                    $status->transaction_status ?? '',
                    $status->fraud_status ?? null,
                    $status->payment_type ?? null,
                );
                $pesanan->refresh();
                $pembayaran->refresh();
            }
        }

        return view('pemesanan.selesai', compact('pesanan', 'pembayaran'));
    }

    private function rangkuman(): array
    {
        $rentang = $this->rentang();
        $keranjang = session('keranjang', []);
        $baris = [];
        $total = 0;
        $hari = 0;

        if ($rentang) {
            $hari = max(1, (int) ceil(abs($rentang['mulai']->diffInMinutes($rentang['selesai'])) / 1440));
        }

        if ($keranjang) {
            $daftar = JenisAlat::whereIn('id_jenis_alat', array_keys($keranjang))->get();

            foreach ($daftar as $jenis) {
                $jumlah = $keranjang[$jenis->id_jenis_alat];
                $subtotal = (float) $jenis->tarif_per_hari * $jumlah * $hari;
                $tersedia = $rentang
                    ? $jenis->jumlahTersedia($rentang['mulai'], $rentang['selesai'])
                    : 0;

                $baris[] = [
                    'jenis' => $jenis,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'tersedia' => $tersedia,
                    'cukup' => $jumlah <= $tersedia,
                ];

                $total += $subtotal;
            }
        }

        $dp = round($total * 0.5);

        return compact('rentang', 'hari', 'baris', 'total', 'dp');
    }
}