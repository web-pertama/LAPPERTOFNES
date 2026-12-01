<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasi';

    protected $primaryKey = 'id_aspirasi';

    protected $fillable = [
        'id_kategori',
        'nama_pengirim',
        'jenis_pengirim',
        'judul',
        'isi_aspirasi',
        'kode_tracking_hash',
        'status',
        'tanggal_kirim',
    ];

    protected $hidden = [
        'kode_tracking_hash',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_aspirasi', 'id_aspirasi');
    }
}
