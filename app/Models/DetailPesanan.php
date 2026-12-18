<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_jenis_alat',
        'jumlah',
        'harga_sewa',
        'subtotal',
        'kondisi_kembali',
        'jumlah_bermasalah',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_sewa' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'jumlah_bermasalah' => 'integer',
        ];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function jenisAlat()
    {
        return $this->belongsTo(JenisAlat::class, 'id_jenis_alat', 'id_jenis_alat');
    }

    public function denda()
    {
        return $this->hasMany(Denda::class, 'id_detail_pesanan', 'id_detail_pesanan');
    }
}