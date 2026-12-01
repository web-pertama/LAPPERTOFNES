<?php

namespace App\Services;

use Illuminate\Support\Str;

class KodePemulihanService
{
    /**
     * Membuat kode pemulihan acak.
     */
    public function buat(): string
    {
        $bagian1 = strtoupper(Str::random(4));
        $bagian2 = strtoupper(Str::random(4));
        $bagian3 = strtoupper(Str::random(4));

        return "LPF-{$bagian1}-{$bagian2}-{$bagian3}";
    }

    /**
     * Mengubah kode pemulihan menjadi hash.
     */
    public function hash(string $kode): string
    {
        return hash('sha256', strtoupper(trim($kode)));
    }

    /**
     * Memeriksa apakah kode pemulihan cocok.
     */
    public function cocok(string $kode, string $hash): bool
    {
        return hash_equals(
            $hash,
            $this->hash($kode)
        );
    }
}
