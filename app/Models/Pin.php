<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pin extends Model
{
    protected $table = 'pin';
    protected $primaryKey = 'id_pin';
    public $timestamps = false;

    protected $fillable = [
        'pemilih_id',
        'pin',
        'status_pin'
    ];
}