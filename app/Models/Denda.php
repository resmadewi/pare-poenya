<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';
    protected $primaryKey = 'id_denda';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_detail_pesanan',
        'jenis',
        'nominal',
        'keterangan',
        'metode_bayar',
        'status',
        'id_transaksi_midtrans',
        'waktu_bayar',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'waktu_bayar' => 'datetime',
        ];
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function detailPesanan()
    {
        return $this->belongsTo(DetailPesanan::class, 'id_detail_pesanan', 'id_detail_pesanan');
    }
}