<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Pesan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HapusPesanKedaluwarsa extends Command
{
    protected $signature = 'pesan:hapus-kedaluwarsa';

    protected $description = 'Menghapus permanen pesan yang sudah melewati waktu Undo';

    public function handle(): int
    {
        $daftarPesan = Pesan::with('lampiran')
            ->whereNotNull('dihapus_pada')
            ->where('dihapus_pada', '<=', now()->subSeconds(10))
            ->get();

        foreach ($daftarPesan as $pesan) {

            // Ambil lokasi file sebelum data dihapus
            $paths = $pesan->lampiran->pluck('path_file')->all();

            // Hapus pesan dan data lampiran dari database
            DB::transaction(function () use ($pesan) {
                $pesan->lampiran()->delete();
                $pesan->delete();
            });

            // Hapus foto/video dari penyimpanan
            if (!empty($paths)) {
                Storage::disk('public')->delete($paths);
            }
        }

        $this->info($daftarPesan->count() . ' pesan kedaluwarsa berhasil dibersihkan.');

        return Command::SUCCESS;
    }
}
