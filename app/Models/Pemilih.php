<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemilih extends Model
{
    protected $table = 'pemilih';

    protected $primaryKey = 'id_pemilih';

    public $timestamps = false;

    protected $fillable = [
        'nama_pemilih',
        'kelas',
    ];
}
