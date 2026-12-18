<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisAlat extends Model
{
    protected $table = 'jenis_alat';
    protected $primaryKey = 'id_jenis_alat';
    public $timestamps = false;

    protected $fillable = [
        'nama_jenis',
        'deskripsi',
        'tarif_per_hari',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'tarif_per_hari' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function detailAlat()
    {
        return $this->hasMany(DetailAlat::class, 'id_jenis_alat', 'id_jenis_alat');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_jenis_alat', 'id_jenis_alat');
    }

    public function jumlahTersedia($mulai, $selesai, $kecualiPesanan = null): int
    {
        $terpakai = DetailPesanan::where('id_jenis_alat', $this->id_jenis_alat)
            ->whereHas('pesanan', function ($q) use ($mulai, $selesai, $kecualiPesanan) {
                $q->whereIn('status', ['Menunggu Pembayaran', 'Terkonfirmasi', 'Sedang Disewa'])
                    ->where('tanggal_mulai', '<', $selesai)
                    ->where('tanggal_selesai', '>', $mulai);
                if ($kecualiPesanan) {
                    $q->where('id_pesanan', '!=', $kecualiPesanan);
                }
            })
            ->sum('jumlah');

        return max(0, $this->stok - (int) $terpakai);
    }
}