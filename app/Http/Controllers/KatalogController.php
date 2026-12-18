<?php

namespace App\Http\Controllers;

use App\Models\JenisAlat;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $rentang = $this->rentang($request);
        $daftar = JenisAlat::orderBy('nama_jenis')->get();

        if ($rentang) {
            foreach ($daftar as $item) {
                $item->tersedia = $item->jumlahTersedia($rentang['mulai'], $rentang['selesai']);
            }
        }

        return view('katalog.index', [
            'daftar' => $daftar,
            'rentang' => $rentang,
        ]);
    }

    public function show(Request $request, JenisAlat $jenisAlat)
    {
        $rentang = $this->rentang($request);
        $jenisAlat->load('detailAlat');

        $tersedia = $rentang
            ? $jenisAlat->jumlahTersedia($rentang['mulai'], $rentang['selesai'])
            : null;

        return view('katalog.show', [
            'jenis' => $jenisAlat,
            'rentang' => $rentang,
            'tersedia' => $tersedia,
        ]);
    }

    public function resetRentang(Request $request)
    {
        $request->session()->forget('rentang');

        return redirect()->route('katalog.index');
    }

    private function rentang(Request $request): ?array
    {
        if ($request->filled('mulai') && $request->filled('selesai')) {
            $request->validate(
                [
                    'mulai' => 'required|date|after_or_equal:now',
                    'selesai' => 'required|date|after:mulai',
                ],
                [
                    'required' => ':attribute wajib diisi.',
                    'date' => ':attribute tidak valid.',
                    'mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum waktu sekarang.',
                    'selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
                ],
                [
                    'mulai' => 'Tanggal mulai',
                    'selesai' => 'Tanggal selesai',
                ]
            );

            $mulai = Carbon::parse($request->input('mulai'));
            $selesai = Carbon::parse($request->input('selesai'));

            session([
                'rentang' => [
                    'mulai' => $mulai->format('Y-m-d H:i'),
                    'selesai' => $selesai->format('Y-m-d H:i'),
                ],
            ]);

            return ['mulai' => $mulai, 'selesai' => $selesai];
        }

        $simpan = session('rentang');

        if (! $simpan) {
            return null;
        }

        return [
            'mulai' => Carbon::parse($simpan['mulai']),
            'selesai' => Carbon::parse($simpan['selesai']),
        ];
    }
}