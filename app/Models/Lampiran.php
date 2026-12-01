<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    protected $table = 'lampiran';

    protected $primaryKey = 'id_lampiran';

    protected $fillable = [
        'id_pesan',
        'nama_file',
        'path_file',
        'jenis_file',
        'ukuran_file',
    ];

    public function pesan()
    {
        return $this->belongsTo(Pesan::class, 'id_pesan', 'id_pesan');
    }
}
