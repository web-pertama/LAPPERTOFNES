<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    public $timestamps = false;

    protected $fillable = [
        'nama_kategori',
        'warna',
        'prioritas',
    ];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_kategori', 'id_kategori');
    }
}
