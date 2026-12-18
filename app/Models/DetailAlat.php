<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailAlat extends Model
{
    protected $table = 'detail_alat';
    protected $primaryKey = 'id_detail_alat';
    public $timestamps = false;

    protected $fillable = [
        'id_jenis_alat',
        'nama_detail',
        'nilai',
    ];

    public function jenisAlat()
    {
        return $this->belongsTo(JenisAlat::class, 'id_jenis_alat', 'id_jenis_alat');
    }
}