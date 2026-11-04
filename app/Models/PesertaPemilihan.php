<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaPemilihan extends Model
{
      protected $table = 'peserta_pemilihan';

    protected $primaryKey = 'id_peserta';

    public $timestamps = false;

    protected $fillable = [
        'pemilih_id',
    ];
}
