<?php

namespace App\Http\Controllers;

use App\Models\CalonPresiden;
use Illuminate\Support\Facades\DB;

class HasilVotingController extends Controller
{
    public function index()
    {
        $hasil = CalonPresiden::leftJoin(
            'suara',
            'calon_presiden.no_urut',
            '=',
            'suara.no_urut'
        )
        ->select(
            'calon_presiden.no_urut',
            'calon_presiden.nama_calon',
            'calon_presiden.foto',
            DB::raw('COUNT(suara.id_suara) as jumlah_suara')
        )
        ->groupBy(
            'calon_presiden.no_urut',
            'calon_presiden.nama_calon',
            'calon_presiden.foto'
        )
        ->orderBy('calon_presiden.no_urut')
        ->get();

        return view('admin.hasil', compact('hasil'));
    }
}