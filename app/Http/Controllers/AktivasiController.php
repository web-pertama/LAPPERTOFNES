<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use App\Models\Pengguna;
use App\Models\TokenAkses;
use Illuminate\Support\Str;

class AktivasiController extends Controller
{
    // Halaman aktivasi
    public function index(Request $request)
    {
        $kodePerangkat = $request->cookie('kode_perangkat');

        if ($kodePerangkat) {
            $pengguna = Pengguna::where(
                'kode_perangkat',
                $kodePerangkat
            )->first();

            if ($pengguna) {
                return redirect('/siswa');
            }
        }

        return view('aktivasi.index');
    }

    // Proses aktivasi akun baru atau pemulihan akun
    public function store(Request $request)
    {
        $request->validate([
            'jenis_proses' => 'required|in:baru,pulihkan',

            'mode_login' => 'required_if:jenis_proses,baru|nullable|in:identitas,anonim',

            'nama_lengkap' => [
                'nullable',
                'string',
                'max:100',
                Rule::requiredIf(
                    fn () => $request->jenis_proses === 'baru'
                        && $request->mode_login === 'identitas'
                ),
            ],

            'token' => 'required_if:jenis_proses,baru|nullable|string',

            'kode_pemulihan' => 'required_if:jenis_proses,pulihkan|nullable|string',
        ]);

        // Jika siswa memilih pemulihan akun
        if ($request->jenis_proses === 'pulihkan') {
            return $this->pulihkanAkun($request);
        }

        // Proses aktivasi akun baru
        $kodePerangkat = $request->cookie('kode_perangkat');

        if ($kodePerangkat) {
            $penggunaLama = Pengguna::where(
                'kode_perangkat',
                $kodePerangkat
            )->first();

            if ($penggunaLama) {
                return redirect('/siswa');
            }
        } else {
            $kodePerangkat = Str::random(64);
        }

        $kodePemulihan = $this->buatKodePemulihan();

        $tokenHash = hash('sha256', trim($request->token));

        DB::transaction(function () use (
            $request,
            $kodePerangkat,
            $tokenHash,
            $kodePemulihan
        ) {
            $tokenAkses = TokenAkses::where(
                'token_hash',
                $tokenHash
            )->lockForUpdate()->first();

            if (!$tokenAkses) {
                throw ValidationException::withMessages([
                    'token' => 'Token tidak valid.'
                ]);
            }

            if ($tokenAkses->digunakan_pada !== null) {
                throw ValidationException::withMessages([
                    'token' => 'Token sudah pernah digunakan.'
                ]);
            }

            if ($tokenAkses->dicabut_pada !== null) {
                throw ValidationException::withMessages([
                    'token' => 'Token sudah dicabut oleh wali kelas.'
                ]);
            }

            $pengguna = Pengguna::create([
                'nama_lengkap' => $request->mode_login === 'identitas'
                    ? $request->nama_lengkap
                    : null,

                'mode_login' => $request->mode_login,
                'kode_perangkat' => $kodePerangkat,

                'kode_pemulihan_hash' => hash(
                    'sha256',
                    $kodePemulihan
                ),
            ]);

            $tokenAkses->update([
                'id_pengguna' => $pengguna->id_pengguna,
                'digunakan_pada' => now(),
            ]);
        });

        return redirect('/siswa')
            ->with('success', 'Perangkat berhasil diaktifkan!')
            ->with('kode_pemulihan', $kodePemulihan)
            ->cookie(
                'kode_perangkat',
                $kodePerangkat,
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'Lax'
            );
    }

    // Proses pemulihan akun
    private function pulihkanAkun(Request $request)
    {
        $kodePemulihan = Str::upper(
            trim($request->kode_pemulihan)
        );

        $hashPemulihan = hash('sha256', $kodePemulihan);

        // Membuat kode perangkat dan kode pemulihan baru
        $kodePerangkat = Str::random(64);
        $kodePemulihanBaru = $this->buatKodePemulihan();

        DB::transaction(function () use (
            $hashPemulihan,
            $kodePerangkat,
            $kodePemulihanBaru
        ) {
            $pengguna = Pengguna::where(
                'kode_pemulihan_hash',
                $hashPemulihan
            )->lockForUpdate()->first();

            if (!$pengguna) {
                throw ValidationException::withMessages([
                    'kode_pemulihan' => 'Kode pemulihan tidak valid atau sudah pernah digunakan.'
                ]);
            }

            // Mengikat akun ke perangkat baru
            $pengguna->update([
                'kode_perangkat' => $kodePerangkat,

                // Kode lama diganti dengan hash kode baru
                'kode_pemulihan_hash' => hash(
                    'sha256',
                    $kodePemulihanBaru
                ),
            ]);
        });

        return redirect('/siswa')
            ->with('success', 'Akun berhasil dipulihkan!')
            ->with('kode_pemulihan', $kodePemulihanBaru)
            ->cookie(
                'kode_perangkat',
                $kodePerangkat,
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'Lax'
            );
    }

    // Membuat kode pemulihan acak
    private function buatKodePemulihan()
    {
        return Str::upper(
            Str::random(8) . '-' .
            Str::random(8) . '-' .
            Str::random(8)
        );
    }


    // Logout siswa
    public function logout(Request $request)
    {
        $pengguna = $request->attributes->get('pengguna');

        if (!$pengguna) {
            return redirect('/aktivasi');
        }

        // Lepaskan ikatan perangkat, tetapi pertahankan akun dan riwayatnya
        $pengguna->update([
            'kode_perangkat' => null,
        ]);

        // Hapus cookie perangkat dan kembali ke halaman aktivasi
        return redirect('/aktivasi')
            ->with('success', 'Kamu berhasil keluar dari akun.')
            ->withCookie(cookie()->forget('kode_perangkat'));
    }


    // Dashboard siswa
    public function dashboard(Request $request)
    {
        $kodePerangkat = $request->cookie('kode_perangkat');

        $pengguna = Pengguna::where(
            'kode_perangkat',
            $kodePerangkat
        )->first();

        if (!$pengguna) {
            return redirect('/aktivasi');
        }

        return view('siswa.dashboard', compact('pengguna'));
    }
}
