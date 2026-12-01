<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'judul',
        'isi_laporan',
        'prioritas_khusus',
        'diarsipkan_pada',
    ];

    protected $casts = [
        'prioritas_khusus' => 'boolean',
        'diarsipkan_pada' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function pesan()
    {
        return $this->hasMany(Pesan::class, 'id_laporan', 'id_laporan');
    }

    public function lampiran()
    {
        return $this->hasManyThrough(
            Lampiran::class,
            Pesan::class,
            'id_laporan',
            'id_pesan',
            'id_laporan',
            'id_pesan'
        );
    }
}
