@extends('layouts.admin')

@section('judul', $jenis->exists ? 'Ubah Jenis Alat' : 'Tambah Jenis Alat')

@section('isi')
    @php
        $ubah = $jenis->exists;
        $baris = old('detail', $detail);
        if (count($baris) === 0) {
            $baris = [[], [], []];
        }
    @endphp

    <div class="admin-judul">
        <h1>{{ $ubah ? 'Ubah Jenis Alat' : 'Tambah Jenis Alat' }}</h1>
    </div>

    <form method="POST" action="{{ $ubah ? route('admin.jenis-alat.update', $jenis) : route('admin.jenis-alat.store') }}">
        @csrf
        @if ($ubah)
            @method('PUT')
        @endif

        <div class="form-dua">
            <div class="kartu">
                <div class="panel-judul" style="margin-bottom: 18px;">Data Jenis Alat</div>

                <div class="form-grup">
                    <label for="nama_jenis">Nama jenis</label>
                    <input type="text" id="nama_jenis" name="nama_jenis" value="{{ old('nama_jenis', $jenis->nama_jenis) }}" required>
                    @error('nama_jenis')
                        <div class="galat">{{ $message }}</div>
                    @enderror
                </div>

                <div class="baris2">
                    <div class="form-grup">
                        <label for="tarif_per_hari">Tarif per hari</label>
                        <input type="number" id="tarif_per_hari" name="tarif_per_hari" min="0" step="1" value="{{ old('tarif_per_hari', $ubah ? (float) $jenis->tarif_per_hari : '') }}" required>
                        @error('tarif_per_hari')
                            <div class="galat">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-grup">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" min="0" step="1" value="{{ old('stok', $ubah ? $jenis->stok : '') }}" required>
                        @error('stok')
                            <div class="galat">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-grup">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="6">{{ old('deskripsi', $jenis->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="galat">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="kartu">
                <div class="panel-judul" style="margin-bottom: 18px;">Detail Alat</div>

                <div id="daftar-baris">
                    @foreach ($baris as $i => $b)
                        <div class="detail-baris">
                            <div class="form-grup">
                                <label>Nama detail</label>
                                <input type="text" name="detail[{{ $i }}][nama_detail]" value="{{ $b['nama_detail'] ?? '' }}">
                            </div>
                            <div class="form-grup">
                                <label>Nilai</label>
                                <input type="text" name="detail[{{ $i }}][nilai]" value="{{ $b['nilai'] ?? '' }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="tambah-baris" class="btn btn-garis btn-kecil">Tambah baris</button>
            </div>
        </div>

        <div class="aksi-form">
            <a href="{{ route('admin.jenis-alat.index') }}" class="btn btn-garis">Batal</a>
            <button type="submit" class="btn btn-utama">Simpan</button>
        </div>
    </form>

    <script>
        let urutan = {{ count($baris) }};

        document.getElementById('tambah-baris').addEventListener('click', function () {
            const baris = document.createElement('div');
            baris.className = 'detail-baris';
            baris.innerHTML = `
                <div class="form-grup">
                    <label>Nama detail</label>
                    <input type="text" name="detail[${urutan}][nama_detail]">
                </div>
                <div class="form-grup">
                    <label>Nilai</label>
                    <input type="text" name="detail[${urutan}][nilai]">
                </div>`;
            document.getElementById('daftar-baris').appendChild(baris);
            urutan++;
        });
    </script>
@endsection