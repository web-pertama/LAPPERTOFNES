<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            [
                'nama_kategori' => 'Hubungan Sosial',
                'warna' => '#EF4444',
                'prioritas' => 1,
            ],
            [
                'nama_kategori' => 'Pembelajaran',
                'warna' => '#3B82F6',
                'prioritas' => 2,
            ],
            [
                'nama_kategori' => 'Fasilitas & Kebersihan',
                'warna' => '#22C55E',
                'prioritas' => 3,
            ],
            [
                'nama_kategori' => 'Saran & Masukan',
                'warna' => '#F97316',
                'prioritas' => 4,
            ],
            [
                'nama_kategori' => 'Lainnya',
                'warna' => '#6B7280',
                'prioritas' => 5,
            ],
        ];

        foreach ($kategori as $item) {
            DB::table('kategori')->updateOrInsert(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
