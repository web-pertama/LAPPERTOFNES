<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AspirasiController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();

        return view('aspirasi.form', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_pengirim' => 'nullable|string|max:100',
            'jenis_pengirim' => 'required|in:siswa,guru,staf',
            'judul' => 'required|string|max:150',
            'isi_aspirasi' => 'required|string',
        ]);

        $kodeTracking = strtoupper(Str::random(12));

        Aspirasi::create([
            'id_kategori' => $request->id_kategori,
            'nama_pengirim' => $request->nama_pengirim,
            'jenis_pengirim' => $request->jenis_pengirim,
            'judul' => $request->judul,
            'isi_aspirasi' => $request->isi_aspirasi,
            'kode_tracking_hash' => hash('sha256', $kodeTracking),
        ]);
return redirect('/')->with([
    'success' => 'Aspirasi berhasil dikirim!',
    'kodeTracking' => $kodeTracking
]);
    }
}
