<?php

namespace App\Http\Middleware;

use App\Models\Pengguna;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAktivasi
{
    public function handle(Request $request, Closure $next): Response
    {
        $kodePerangkat = $request->cookie('kode_perangkat');

        if (!$kodePerangkat) {
            return redirect('/aktivasi');
        }

        $pengguna = Pengguna::where(
            'kode_perangkat',
            $kodePerangkat
        )->first();

        if (!$pengguna) {
            return redirect('/aktivasi');
        }

        $request->attributes->set('pengguna', $pengguna);

        return $next($request);
    }
}
