<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $table = 'tanggapan';

    protected $primaryKey = 'id_tanggapan';

    protected $fillable = [
        // 'id_aspirasi',
        'username',
        'isi_tanggapan',
        'tanggal_tanggapan',
    ];

    public function aspirasi()
    {
        return $this->belongsTo(Aspirasi::class, 'id_aspirasi', 'id_aspirasi');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'username', 'username');
    }
}
