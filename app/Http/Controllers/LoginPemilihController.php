<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pin;
use App\Models\Pemilih;


class LoginPemilihController extends Controller
{
   
      public function index()
    {
        return view('pemilih.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'pin' => 'required',
        ]);

        $dataPin = Pin::where('pin', $request->pin)
            ->where('status_pin', 'aktif')
            ->first();

        if (!$dataPin) {
            return back()->with('error', 'PIN tidak valid atau sudah digunakan!');
        }

        $pemilih = Pemilih::find($dataPin->pemilih_id);

        if (!$pemilih) {
            return back()->with('error', 'Data pemilih tidak ditemukan!');
        }

        session([
            'pemilih_id' => $pemilih->id_pemilih,
        ]);

        return redirect()->route('pemilih.calon');
    }
}
