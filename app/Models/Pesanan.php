<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_sewa',
        'nominal_dp',
        'status',
        'batas_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
            'batas_pembayaran' => 'datetime',
            'total_sewa' => 'decimal:2',
            'nominal_dp' => 'decimal:2',
        ];
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    public function jaminan()
    {
        return $this->hasOne(Jaminan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_pesanan', 'id_pesanan');
    }

    public function denda()
    {
        return $this->hasMany(Denda::class, 'id_pesanan', 'id_pesanan');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_pesanan', 'id_pesanan');
    }
}