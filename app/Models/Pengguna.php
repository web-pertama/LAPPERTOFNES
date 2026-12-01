<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama_lengkap',
        'mode_login',
        'kode_perangkat',
        'kode_pemulihan_hash',
    ];

    protected $hidden = [
    'kode_perangkat',
    'kode_pemulihan_hash',
];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'id_pengguna', 'id_pengguna');
    }
    
    public function tokenAkses()
{
    return $this->hasMany(
        TokenAkses::class,
        'id_pengguna',
        'id_pengguna'
    );
}
}
