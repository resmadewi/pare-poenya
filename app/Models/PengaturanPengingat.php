<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPengingat extends Model
{
    protected $table = 'pengaturan_pengingat';
    protected $primaryKey = 'id_pengaturan';
    public $timestamps = false;

    protected $fillable = [
        'durasi_jam',
    ];

    protected function casts(): array
    {
        return [
            'durasi_jam' => 'integer',
        ];
    }

    public static function durasi(): int
    {
        return (int) (static::query()->value('durasi_jam') ?? 3);
    }
}