@extends('layouts.app')

@section('judul', 'Pemesanan')

@section('isi')
    @php
        $sisa = $total - $dp;
        $semuaCukup = collect($baris)->every(fn ($b) => $b['cukup']);
        $bisaBayar = $rentang && count($baris) > 0 && $semuaCukup;
    @endphp

    <div class="langkah">
        <div class="item"><span class="no">1</span> Pilih alat</div>
        <span class="garis-langkah"></span>
        <div class="item"><span class="no">2</span> Pembayaran</div>
        <span class="garis-langkah"></span>
        <div class="item"><span class="no mati">3</span> <span style="color: var(--teks-redup);">Selesai</span></div>
    </div>

    <div class="pesan-grid">
        <div class="kartu" style="padding: 24px;">
            <div class="panel-judul" style="margin-bottom: 14px;">Pesanan Anda</div>

            @if ($rentang)
                <div class="info-rentang" style="margin-bottom: 8px;">
                    <span>
                        <strong>{{ $rentang['mulai']->format('d/m/Y H:i') }}</strong>
                        sampai <strong>{{ $rentang['selesai']->format('d/m/Y H:i') }}</strong>
                        ({{ $hari }} hari)
                    </span>
                    <a href="{{ route('katalog.index') }}">Ubah tanggal</a>
                </div>
            @else
                <div class="info-rentang" style="margin-bottom: 8px;">
                    <span>Tanggal sewa belum dipilih.</span>
                    <a href="{{ route('katalog.index') }}">Pilih tanggal</a>
                </div>
            @endif

            @forelse ($baris as $b)
                <div class="baris-pesan">
                    <div>
                        <div class="nama">{{ $b['jenis']->nama_jenis }}</div>
                        <div class="sub">Rp {{ number_format($b['jenis']->tarif_per_hari, 0, ',', '.') }}/hari</div>
                        @if ($rentang && ! $b['cukup'])
                            <div class="galat-baris">Melebihi ketersediaan (tersedia {{ $b['tersedia'] }}). Kurangi jumlahnya.</div>
                        @endif
                    </div>

                    <div class="stepper-jumlah">
                        <form method="POST" action="{{ route('keranjang.ubah', $b['jenis']) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="jumlah" value="{{ $b['jumlah'] - 1 }}">
                            <button type="submit" aria-label="Kurangi">&minus;</button>
                        </form>
                        <span>{{ $b['jumlah'] }}</span>
                        <form method="POST" action="{{ route('keranjang.ubah', $b['jenis']) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="jumlah" value="{{ $b['jumlah'] + 1 }}">
                            <button type="submit" aria-label="Tambah">+</button>
                        </form>
                    </div>

                    <div class="harga-sub">Rp {{ number_format($b['subtotal'], 0, ',', '.') }}</div>
                </div>
            @empty
                <p class="petunjuk" style="margin: 18px 0 0;">Belum ada alat di pesanan. Tombol &minus; pada jumlah 1 akan menghapus alat dari pesanan.</p>
            @endforelse

            <div style="margin-top: 18px;">
                <a href="{{ route('katalog.index') }}" class="tautan-oranye">+ Tambah alat lain</a>
            </div>
        </div>

        <div class="kartu" style="padding: 24px;">
            <div class="panel-judul" style="margin-bottom: 12px;">Ringkasan</div>

            <div class="ringkas-baris">
                <span>Total sewa</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <div class="ringkas-dp">
                <span>DP 50%</span>
                <span>Rp {{ number_format($dp, 0, ',', '.') }}</span>
            </div>
            <div class="ringkas-baris">
                <span>Sisa pembayaran</span>
                <span>Rp {{ number_format($sisa, 0, ',', '.') }}</span>
            </div>

            <span class="chip-oranye">Bayar dalam 3 jam</span>

            <form method="POST" action="{{ url('/pemesanan') }}">
                @csrf

                <div class="pilih-bayar">
                    <label>
                        <input type="radio" name="jenis_pembayaran" value="DP" checked>
                        Bayar DP 50% (Rp {{ number_format($dp, 0, ',', '.') }})
                    </label>
                    <label>
                        <input type="radio" name="jenis_pembayaran" value="Lunas">
                        Bayar lunas (Rp {{ number_format($total, 0, ',', '.') }})
                    </label>
                </div>

                <button type="submit" id="tombol-bayar" class="btn btn-utama btn-blok" style="margin-top: 16px;" {{ $bisaBayar ? '' : 'disabled' }}>
                    Bayar DP via Midtrans
                </button>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('input[name="jenis_pembayaran"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                document.getElementById('tombol-bayar').textContent =
                    this.value === 'Lunas' ? 'Bayar Lunas via Midtrans' : 'Bayar DP via Midtrans';
            });
        });
    </script>
@endsection