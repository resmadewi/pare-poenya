<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jaminan extends Model
{
    protected $table = 'jaminan';
    protected $primaryKey = 'id_jaminan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'jenis_identitas',
        'nomor_identitas',
        'status_pengembalian',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}