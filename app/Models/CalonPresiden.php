<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonPresiden extends Model
{
    protected $table = 'calon_presiden';

    protected $primaryKey = 'no_urut';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'no_urut',
        'nama_calon',
        'foto',
        'visi',
        'misi',
    ];
}
