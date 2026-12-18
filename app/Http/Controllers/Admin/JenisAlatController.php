<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisAlatController extends Controller
{
    public function index(Request $request)
    {
        $daftar = JenisAlat::orderBy('nama_jenis')->get();

        $terpilih = $request->filled('id')
            ? $daftar->firstWhere('id_jenis_alat', (int) $request->input('id'))
            : null;
        $terpilih = $terpilih ?? $daftar->first();
        $terpilih?->load('detailAlat');

        return view('admin.jenis-alat.index', compact('daftar', 'terpilih'));
    }

    public function create()
    {
        return view('admin.jenis-alat.form', [
            'jenis' => new JenisAlat(),
            'detail' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $jenis = JenisAlat::create([
                'nama_jenis' => $data['nama_jenis'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tarif_per_hari' => $data['tarif_per_hari'],
                'stok' => $data['stok'],
            ]);

            $this->simpanDetail($jenis, $data['detail'] ?? []);
        });

        return redirect()
            ->route('admin.jenis-alat.index')
            ->with('sukses', 'Jenis alat berhasil ditambahkan.');
    }

    public function edit(JenisAlat $jenisAlat)
    {
        return view('admin.jenis-alat.form', [
            'jenis' => $jenisAlat,
            'detail' => $jenisAlat->detailAlat()->get(['nama_detail', 'nilai'])->toArray(),
        ]);
    }

    public function update(Request $request, JenisAlat $jenisAlat)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data, $jenisAlat) {
            $jenisAlat->update([
                'nama_jenis' => $data['nama_jenis'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tarif_per_hari' => $data['tarif_per_hari'],
                'stok' => $data['stok'],
            ]);

            $jenisAlat->detailAlat()->delete();
            $this->simpanDetail($jenisAlat, $data['detail'] ?? []);
        });

        return redirect()
            ->route('admin.jenis-alat.index', ['id' => $jenisAlat->id_jenis_alat])
            ->with('sukses', 'Jenis alat berhasil diperbarui.');
    }

    public function destroy(JenisAlat $jenisAlat)
    {
        if ($jenisAlat->detailPesanan()->exists()) {
            return redirect()
                ->route('admin.jenis-alat.index')
                ->with('galat', 'Jenis alat tidak dapat dihapus karena sudah pernah dipesan.');
        }

        $jenisAlat->delete();

        return redirect()
            ->route('admin.jenis-alat.index')
            ->with('sukses', 'Jenis alat berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate(
            [
                'nama_jenis' => 'required|string|max:100',
                'tarif_per_hari' => 'required|numeric|min:0',
                'stok' => 'required|integer|min:0',
                'deskripsi' => 'nullable|string|max:1000',
                'detail' => 'nullable|array',
                'detail.*.nama_detail' => 'nullable|string|max:100',
                'detail.*.nilai' => 'nullable|string|max:255',
            ],
            [
                'required' => ':attribute wajib diisi.',
                'numeric' => ':attribute harus berupa angka.',
                'integer' => ':attribute harus berupa bilangan bulat.',
                'min' => ':attribute tidak boleh kurang dari :min.',
                'max' => ':attribute maksimal :max karakter.',
            ],
            [
                'nama_jenis' => 'Nama jenis',
                'tarif_per_hari' => 'Tarif per hari',
                'stok' => 'Stok',
                'deskripsi' => 'Deskripsi',
            ]
        );
    }

    private function simpanDetail(JenisAlat $jenis, array $detail): void
    {
        foreach ($detail as $baris) {
            $nama = trim($baris['nama_detail'] ?? '');
            $nilai = trim($baris['nilai'] ?? '');

            if ($nama === '' || $nilai === '') {
                continue;
            }

            $jenis->detailAlat()->create([
                'nama_detail' => $nama,
                'nilai' => $nilai,
            ]);
        }
    }
}