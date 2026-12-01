<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';

    protected $primaryKey = 'id_pesan';

    protected $fillable = [
        'id_laporan',
        'pengirim',
        'isi_pesan',
        'terkirim_pada',
        'diterima_pada',
        'dibaca_pada',
        'dihapus_pada',
    ];

    protected $casts = [
        'terkirim_pada' => 'datetime',
        'diterima_pada' => 'datetime',
        'dibaca_pada' => 'datetime',
        'dihapus_pada' => 'datetime',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'id_laporan', 'id_laporan');
    }

    public function lampiran()
    {
        return $this->hasMany(Lampiran::class, 'id_pesan', 'id_pesan');
    }
}
