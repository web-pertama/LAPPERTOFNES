<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suara extends Model
{
    protected $table = 'suara';
    protected $primaryKey = 'id_suara';

    public $timestamps = false;

    protected $fillable = [
        'no_urut',
    ];
}