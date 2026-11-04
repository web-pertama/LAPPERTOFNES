<?php

namespace App\Http\Controllers;

use App\Models\Pemilih;
use App\Models\CalonPresiden;
use App\Models\Suara;
use App\Http\Controllers\AdminController;


class AdminController extends Controller
{
    public function index()
    {
        
        $jumlahPemilih = Pemilih::count();
        $jumlahCalon = CalonPresiden::count();
        $jumlahSuara = Suara::count();

        return view('admin.dashboard', compact(
            'jumlahPemilih',
            'jumlahCalon',
            'jumlahSuara'
        ));
    }

    public function dataPemilih()
{
    $pemilih = Pemilih::orderBy('nama_pemilih')->get();

    return view('admin.pemilih', compact('pemilih'));
}

public function dataCalon()
{
    $calon = CalonPresiden::orderBy('no_urut')->get();

    return view('admin.calon', compact('calon'));
}
}