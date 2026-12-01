<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Laporan;
use App\Models\Pesan;
use App\Models\Lampiran;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;


class LaporanController extends Controller
{
    public function create()
    {
        $kategori = Kategori::orderBy('prioritas')->get();

        return view('siswa.buat-laporan', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul' => 'required|string|max:150',
            'isi_laporan' => 'required|string',
        ]);

        $kodePerangkat = $request->cookie('kode_perangkat');

        $pengguna = Pengguna::where(
            'kode_perangkat',
            $kodePerangkat
        )->first();

        if (!$pengguna) {
            return redirect('/aktivasi');
        }

        DB::transaction(function () use ($request, $pengguna) {

            $laporan = Laporan::create([
                'id_pengguna' => $pengguna->id_pengguna,
                'id_kategori' => $request->id_kategori,
                'judul' => $request->judul,
                'isi_laporan' => $request->isi_laporan,
                'prioritas_khusus' => false,
            ]);

            Pesan::create([
                'id_laporan' => $laporan->id_laporan,
                'pengirim' => 'siswa',
                'isi_pesan' => $request->isi_laporan,
            ]);

        });

        return redirect('/siswa')
            ->with('success', 'Laporan berhasil dikirim!');
    }

    public function index(Request $request)
{
    $kodePerangkat = $request->cookie('kode_perangkat');

    $pengguna = Pengguna::where(
        'kode_perangkat',
        $kodePerangkat
    )->first();

    if (!$pengguna) {
        return redirect('/aktivasi');
    }

    $laporan = Laporan::with('kategori')
        ->where('id_pengguna', $pengguna->id_pengguna)
        ->latest()
        ->get();

    return view('siswa.laporan', compact('laporan'));
}

public function detail(Request $request, $id)
{
    $kodePerangkat = $request->cookie('kode_perangkat');

    $pengguna = Pengguna::where(
        'kode_perangkat',
        $kodePerangkat
    )->first();

    if (!$pengguna) {
        return redirect('/aktivasi');
    }

    $laporan = Laporan::with(['kategori', 'pesan.lampiran'])
        ->where('id_pengguna', $pengguna->id_pengguna)
        ->where('id_laporan', $id)
        ->firstOrFail();

    return view('siswa.detail-laporan', compact('laporan'));
}


public function kirimPesan(Request $request, $id)
{
    $request->validate([
        'isi_pesan' => 'nullable|string',
        'lampiran' => 'nullable|array|max:5',
        'lampiran.*' => [
            'file',
            'mimes:jpg,jpeg,png,webp,mp4,mov,webm',
            'max:20480',
        ],
    ]);

    if (!$request->filled('isi_pesan') && !$request->hasFile('lampiran')) {
        return back()->withErrors([
            'isi_pesan' => 'Tulis pesan atau pilih foto/video terlebih dahulu.',
        ]);
    }

    $kodePerangkat = $request->cookie('kode_perangkat');

    $pengguna = Pengguna::where(
        'kode_perangkat',
        $kodePerangkat
    )->first();

    if (!$pengguna) {
        return redirect('/aktivasi');
    }

    $laporan = Laporan::where(
        'id_pengguna',
        $pengguna->id_pengguna
    )
    ->where('id_laporan', $id)
    ->firstOrFail();

    DB::transaction(function () use ($request, $laporan) {

       $pesan = Pesan::create([
    'id_laporan' => $laporan->id_laporan,
    'pengirim' => 'siswa',
    'isi_pesan' => $request->isi_pesan,
    'diterima_pada' => Cache::has('wali_kelas_online') ? now() : null,
]);

        if ($request->hasFile('lampiran')) {

            foreach ($request->file('lampiran') as $file) {

                $path = $file->store('lampiran', 'public');

                $jenis = str_starts_with(
                    $file->getMimeType(),
                    'image/'
                ) ? 'foto' : 'video';

                Lampiran::create([
                    'id_pesan' => $pesan->id_pesan,
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'jenis_file' => $jenis,
                    'ukuran_file' => $file->getSize(),
                ]);
            }
        }
    });

    return redirect('/siswa/laporan/' . $id);
}

public function hapusPesan(Request $request, $id, $pesan)
{
    $kodePerangkat = $request->cookie('kode_perangkat');

    $pengguna = Pengguna::where('kode_perangkat', $kodePerangkat)->first();

    if (!$pengguna) {
        return redirect('/aktivasi');
    }

    $laporan = Laporan::where('id_pengguna', $pengguna->id_pengguna)
        ->where('id_laporan', $id)
        ->firstOrFail();

    $pesan = Pesan::where('id_laporan', $laporan->id_laporan)
        ->where('id_pesan', $pesan)
        ->where('pengirim', 'siswa')
        ->firstOrFail();

    // Sembunyikan pesan sementara
    $pesan->update([
        'dihapus_pada' => now()
    ]);

    return redirect('/siswa/laporan/' . $id)
        ->with('hapus_pesan_id', $pesan->id_pesan);
}


public function undoHapusPesan(Request $request, $id, $pesan)
{
    $kodePerangkat = $request->cookie('kode_perangkat');

    $pengguna = Pengguna::where('kode_perangkat', $kodePerangkat)->first();

    if (!$pengguna) {
        return redirect('/aktivasi');
    }

    $laporan = Laporan::where('id_pengguna', $pengguna->id_pengguna)
        ->where('id_laporan', $id)
        ->firstOrFail();

    // Cari pesan siswa yang dihapus maksimal 10 detik lalu
    $pesan = Pesan::where('id_laporan', $laporan->id_laporan)
        ->where('id_pesan', $pesan)
        ->where('pengirim', 'siswa')
        ->whereNotNull('dihapus_pada')
        ->where('dihapus_pada', '>=', now()->subSeconds(10))
        ->firstOrFail();

    // Pulihkan pesan
    $pesan->update([
        'dihapus_pada' => null
    ]);

    return redirect('/siswa/laporan/' . $id)
        ->with('success', 'Pesan berhasil dipulihkan.');
}

}