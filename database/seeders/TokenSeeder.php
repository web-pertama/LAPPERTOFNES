<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TokenSeeder extends Seeder
{
    public function run(): void
    {
        $token = 'LAPPERTOFNES-2026';

        DB::table('token_akses')->updateOrInsert(
            [
                'token_hash' => hash('sha256', $token),
            ],
            [
                'maksimal_aktivasi' => 37,
                'jumlah_aktivasi' => 0,
            ]
        );
    }
}
