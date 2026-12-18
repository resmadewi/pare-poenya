@extends('layouts.admin')

@section('judul', 'Jenis Alat')

@section('isi')
    <div class="admin-judul">
        <h1>Jenis Alat</h1>
        <a href="{{ route('admin.jenis-alat.create') }}" class="btn btn-utama">Tambah Jenis Alat</a>
    </div>

    <div class="dua-kolom">
        <div class="tabel-bungkus">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Nama Jenis</th>
                        <th>Tarif per Hari</th>
                        <th>Stok</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $item)
                        <tr class="{{ $terpilih && $terpilih->id_jenis_alat == $item->id_jenis_alat ? 'terpilih' : '' }}">
                            <td>
                                <a class="nama" href="{{ route('admin.jenis-alat.index', ['id' => $item->id_jenis_alat]) }}">{{ $item->nama_jenis }}</a>
                            </td>
                            <td>Rp {{ number_format($item->tarif_per_hari, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('admin.jenis-alat.edit', $item) }}" class="btn btn-garis btn-kecil">Ubah</a>
                                    <form method="POST" action="{{ route('admin.jenis-alat.destroy', $item) }}" onsubmit="return confirm('Hapus jenis alat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="kosong">Belum ada jenis alat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kartu">
            <div class="panel-judul">Detail Alat</div>

            @if ($terpilih)
                <div class="panel-sub">{{ $terpilih->nama_jenis }}</div>

                @if ($terpilih->deskripsi)
                    <p style="font-size: 14px; margin-bottom: 14px;">{{ $terpilih->deskripsi }}</p>
                @endif

                @if ($terpilih->detailAlat->isEmpty())
                    <p class="panel-sub">Belum ada detail.</p>
                @else
                    <dl class="daftar-detail">
                        @foreach ($terpilih->detailAlat as $detail)
                            <div>
                                <dt>{{ $detail->nama_detail }}</dt>
                                <dd>{{ $detail->nilai }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                <a href="{{ route('admin.jenis-alat.edit', $terpilih) }}" class="btn btn-garis btn-blok">Ubah Detail</a>
            @else
                <p class="panel-sub">Pilih jenis alat untuk melihat detailnya.</p>
            @endif
        </div>
    </div>
@endsection