<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use App\Models\Laporan;
use App\Models\Pesan;
use Illuminate\Http\Request;
use App\Models\TokenAkses;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;

class AdminController extends Controller
{
    // Dashboard wali kelas
    public function dashboard()
    {
        $total = Laporan::whereNull('diarsipkan_pada')->count();

        $prioritas = Laporan::whereNull('diarsipkan_pada')
            ->where('prioritas_khusus', true)
            ->count();

        $laporanTerbaru = Laporan::with([
            'kategori',
            'pengguna'
        ])
            ->whereNull('diarsipkan_pada')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'total',
            'prioritas',
            'laporanTerbaru'
        ));
    }

    // Halaman pilihan laporan
    public function laporan()
    {
        $totalAnonim = Laporan::whereNull('diarsipkan_pada')
            ->whereHas('pengguna', function ($query) {
                $query->where('mode_login', 'anonim');
            })->count();

        $totalIdentitas = Laporan::whereNull('diarsipkan_pada')
            ->whereHas('pengguna', function ($query) {
                $query->where('mode_login', 'identitas');
            })->count();

        return view('admin.pilih-laporan', compact(
            'totalAnonim',
            'totalIdentitas'
        ));
    }

    // Detail laporan dan percakapan
    public function detail($id)
    {
        $laporan = Laporan::with([
            'kategori',
            'pengguna',
            'pesan.lampiran'
        ])->findOrFail($id);

        // Tandai pesan siswa sebagai sudah diterima
        $laporan->pesan()
            ->where('pengirim', 'siswa')
            ->whereNull('diterima_pada')
            ->update([
                'diterima_pada' => now()
            ]);

        // Tandai pesan siswa sebagai sudah dibaca
        $laporan->pesan()
            ->where('pengirim', 'siswa')
            ->whereNull('dibaca_pada')
            ->update([
                'dibaca_pada' => now()
            ]);

        return view('admin.detail-laporan', compact('laporan'));
    }

    // Membalas pesan siswa
    public function balasPesan(Request $request, $id)
    {
        $request->validate([
            'isi_pesan' => 'required|string',
        ]);

        $laporan = Laporan::findOrFail($id);

        Pesan::create([
            'id_laporan' => $laporan->id_laporan,
            'pengirim' => 'admin',
            'isi_pesan' => $request->isi_pesan,
        ]);

        return back()->with(
            'success',
            'Balasan berhasil dikirim.'
        );
    }

    // Mengatur prioritas khusus
    public function updatePrioritas(Request $request, $id)
    {
        $request->validate([
            'prioritas_khusus' => 'required|boolean',
        ]);

        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'prioritas_khusus' => $request->prioritas_khusus,
        ]);

        return back()->with(
            'success',
            'Prioritas laporan berhasil diperbarui.'
        );
    }

    // Status wali kelas online
    public function heartbeat()
    {
        Cache::put(
            'wali_kelas_online',
            true,
            now()->addSeconds(15)
        );

        return response()->json([
            'status' => 'online'
        ]);
    }

    // Daftar laporan anonim
    public function laporanAnonim()
    {
        $laporan = Laporan::with(['kategori', 'pengguna'])
            ->whereNull('diarsipkan_pada')
            ->whereHas('pengguna', function ($query) {
                $query->where('mode_login', 'anonim');
            })
            ->orderByDesc('prioritas_khusus')
            ->latest()
            ->get();

        return view('admin.laporan', [
            'laporan' => $laporan,
            'judulHalaman' => 'Laporan Anonim',
        ]);
    }

    // Daftar laporan identitas
    public function laporanIdentitas()
    {
        $laporan = Laporan::with(['kategori', 'pengguna'])
            ->whereNull('diarsipkan_pada')
            ->whereHas('pengguna', function ($query) {
                $query->where('mode_login', 'identitas');
            })
            ->orderByDesc('prioritas_khusus')
            ->latest()
            ->get();

        return view('admin.laporan', [
            'laporan' => $laporan,
            'judulHalaman' => 'Laporan Identitas',
        ]);
    }

    // ==========================================
    // FITUR ARSIP PERCAKAPAN
    // ==========================================

    // Mengarsipkan percakapan
    public function arsipkanLaporan($id)
    {
        $laporan = Laporan::whereNull('diarsipkan_pada')
            ->findOrFail($id);

        $laporan->update([
            'diarsipkan_pada' => now(),
        ]);

        return back()->with(
            'success',
            'Percakapan berhasil diarsipkan.'
        );
    }

    // Menampilkan daftar percakapan yang diarsipkan
    public function arsip()
    {
        $laporan = Laporan::with(['kategori', 'pengguna'])
            ->whereNotNull('diarsipkan_pada')
            ->latest('diarsipkan_pada')
            ->get();

        return view('admin.arsip', compact('laporan'));
    }

    // Mengembalikan percakapan ke daftar aktif
    public function bukaArsip($id)
    {
        $laporan = Laporan::whereNotNull('diarsipkan_pada')
            ->findOrFail($id);

        $laporan->update([
            'diarsipkan_pada' => null,
        ]);

        return back()->with(
            'success',
            'Percakapan berhasil dikembalikan ke daftar aktif.'
        );
    }

    // ==========================================
    // MANAJEMEN TOKEN
    // ==========================================

    // Menampilkan daftar token perangkat
    public function token()
    {
        $daftarToken = TokenAkses::with('pengguna')->get();

        return view('admin.token', compact('daftarToken'));
    }

    // Membuat token baru untuk satu perangkat
    public function buatToken()
    {
        do {
            $token = 'LPT-' . Str::upper(Str::random(6))
                . '-' . Str::upper(Str::random(6));

            $tokenHash = hash('sha256', $token);

        } while (TokenAkses::where('token_hash', $tokenHash)->exists());

        TokenAkses::create([
            'token_hash' => $tokenHash,
            'token_terenkripsi' => Crypt::encryptString($token),
            'id_pengguna' => null,
            'maksimal_aktivasi' => 1,
            'jumlah_aktivasi' => 0,
            'digunakan_pada' => null,
            'dicabut_pada' => null,
        ]);

        return redirect()
            ->route('admin.token')
            ->with('token_baru', $token)
            ->with('success', 'Token perangkat berhasil dibuat.');
    }

    // Melihat token yang belum digunakan
    public function lihatToken($tokenHash)
    {
        $token = TokenAkses::where('token_hash', $tokenHash)
            ->firstOrFail();

        if ($token->digunakan_pada || $token->dicabut_pada) {
            return redirect()
                ->route('admin.token')
                ->with('error', 'Token tidak dapat ditampilkan karena sudah digunakan atau dicabut.');
        }

        if (!$token->token_terenkripsi) {
            return redirect()
                ->route('admin.token')
                ->with('error', 'Token ini dibuat sebelum fitur penyimpanan terenkripsi. Silakan buat token baru.');
        }

        try {
            $tokenAsli = Crypt::decryptString(
                $token->token_terenkripsi
            );
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()
                ->route('admin.token')
                ->with('error', 'Token gagal dibuka. Silakan buat token baru.');
        }

        return redirect()
            ->route('admin.token')
            ->with('token_dilihat', $tokenAsli);
    }

    // Mencabut token yang belum digunakan
    public function cabutToken($tokenHash)
    {
        $token = TokenAkses::findOrFail($tokenHash);

        if ($token->digunakan_pada !== null) {
            return back()->with(
                'error',
                'Token sudah digunakan dan tidak dapat dicabut melalui fitur ini.'
            );
        }

        if ($token->dicabut_pada !== null) {
            return back()->with(
                'error',
                'Token tersebut sudah dicabut.'
            );
        }

        $token->update([
            'dicabut_pada' => now(),
        ]);

        return back()->with(
            'success',
            'Token berhasil dicabut.'
        );
    }
}
