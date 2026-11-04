<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pin;
use App\Models\CalonPresiden;
use App\Models\PesertaPemilihan;
use App\Models\Suara;

class VotingController extends Controller
{
    // Menampilkan daftar calon
    public function index()
    {
        if (!session()->has('pemilih_id')) {
            return redirect()->route('pemilih.login');
        }

        $calon = CalonPresiden::orderBy('no_urut')->get();

        return view('pemilih.calon', compact('calon'));
    }

    // Menampilkan halaman konfirmasi
    public function konfirmasi(Request $request)
    {
        if (!session()->has('pemilih_id')) {
            return redirect()->route('pemilih.login');
        }

        $request->validate([
            'no_urut' => 'required|exists:calon_presiden,no_urut',
        ]);

        $calon = CalonPresiden::findOrFail($request->no_urut);

        session([
            'calon_dipilih' => $calon->no_urut,
        ]);

        return view('pemilih.konfirmasi', compact('calon'));
    }

    // Menyimpan suara setelah pemilih menekan Simpan
    public function simpan()
    {
        $pemilihId = session('pemilih_id');
        $noUrut = session('calon_dipilih');

        if (!$pemilihId || !$noUrut) {
            return redirect()->route('pemilih.login');
        }

        $berhasil = DB::transaction(function () use ($pemilihId, $noUrut) {

            $pin = Pin::where('pemilih_id', $pemilihId)
                ->lockForUpdate()
                ->first();

            if (!$pin || $pin->status_pin !== 'aktif') {
                return false;
            }

            if (PesertaPemilihan::where('pemilih_id', $pemilihId)->exists()) {
                return false;
            }

            PesertaPemilihan::create([
                'pemilih_id' => $pemilihId,
            ]);

            Suara::create([
                'no_urut' => $noUrut,
            ]);

            $pin->update([
                'status_pin' => 'digunakan',
            ]);

            return true;
        });

        if (!$berhasil) {
            session()->forget(['pemilih_id', 'calon_dipilih']);

            return redirect()->route('pemilih.login')
                ->with('error', 'PIN sudah digunakan atau suara telah diberikan!');
        }

        session()->forget(['pemilih_id', 'calon_dipilih']);

        return redirect()->route('pemilih.sukses');
    }
}
