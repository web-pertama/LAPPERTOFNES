<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pengguna;

class TokenAkses extends Model
{
    protected $table = 'token_akses';

    protected $primaryKey = 'token_hash';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
    'token_hash',
    'token_terenkripsi',
    'id_pengguna',
    'maksimal_aktivasi',
    'jumlah_aktivasi',
    'digunakan_pada',
    'dicabut_pada',
];

    protected $casts = [
        'digunakan_pada' => 'datetime',
        'dicabut_pada' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}
