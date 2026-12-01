@extends('layouts.admin')

@section('title', 'Token Akses')
@section('page-title', 'Token Akses')

@section('content')

<style>
    .token-page {
        display: flex;
        flex-direction: column;
        gap: 23px;
    }

    /* HEADER */
    .token-hero {
        background: linear-gradient(120deg, #174b35, #218653, #42a875);
        color: white;
        border-radius: 19px;
        padding: 29px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 9px 25px rgba(23,107,64,.12);
    }

    .token-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border-radius: 50%;
        right: -55px;
        top: -110px;
        background: rgba(255,255,255,.09);
    }

    .token-hero-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .token-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 13px;
    }

    .token-hero h1 {
        font-size: 24px;
        margin-bottom: 8px;
        font-weight: 800;
    }

    .token-hero p {
        color: rgba(255,255,255,.82);
        font-size: 11px;
        line-height: 1.8;
    }

    .btn-token-create {
        background: white;
        color: #176b40;
        border: none;
        border-radius: 10px;
        padding: 13px 18px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-token-create:hover {
        background: #e9f5ec;
        transform: translateY(-2px);
    }

    /* ALERT */
    .token-alert {
        padding: 17px 19px;
        border-radius: 13px;
        font-size: 12px;
        line-height: 1.7;
    }

    .token-alert.success {
        background: #e7f6eb;
        color: #18743e;
        border: 1px solid #cdebd5;
    }

    .token-alert.error {
        background: #fff0f0;
        color: #bd3838;
        border: 1px solid #f4d3d3;
    }

    .token-alert.warning {
        background: #fff9e9;
        color: #8a681c;
        border: 1px solid #f0e2b9;
    }

    .token-alert h4 {
        font-size: 13px;
        margin-bottom: 4px;
    }

    .token-alert p {
        font-size: 11px;
        margin-bottom: 12px;
    }

    .token-copy {
        display: flex;
        gap: 9px;
        margin-top: 12px;
    }

    .token-copy input {
        flex: 1;
        min-width: 0;
        background: white;
        border: 1px solid #eadfbf;
        border-radius: 9px;
        padding: 12px;
        color: #405548;
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        outline: none;
    }

    .token-copy button {
        border: none;
        background: #218653;
        color: white;
        border-radius: 9px;
        padding: 0 16px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .token-copy button:hover {
        background: #176b40;
    }

    /* STATISTIK */
    .token-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .token-stat {
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 15px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
    }

    .token-stat-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .token-stat p {
        color: #87968c;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .token-stat h2 {
        color: #263b30;
        font-size: 23px;
    }

    /* TABEL */
    .token-card {
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
    }

    .token-card-header {
        padding: 22px 24px;
        border-bottom: 1px solid #eaf0eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .token-card-header h3 {
        font-size: 15px;
        color: #263b30;
        margin-bottom: 5px;
    }

    .token-card-header p {
        color: #91a096;
        font-size: 10px;
    }

    .token-total {
        background: #e7f4eb;
        color: #218653;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .token-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .token-table th {
        background: #f7faf7;
        color: #839188;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        padding: 15px 17px;
        white-space: nowrap;
    }

    .token-table td {
        padding: 16px 17px;
        border-bottom: 1px solid #edf2ee;
        color: #53675a;
        font-size: 11px;
        vertical-align: middle;
    }

    .token-table tbody tr:hover {
        background: #f9fcf9;
    }

    .token-table tbody tr:last-child td {
        border-bottom: none;
    }

    .token-number {
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #edf5ef;
        color: #218653;
        font-weight: 700;
        font-size: 10px;
    }

    .token-status {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .token-status.revoked {
        background: #fff0f0;
        color: #c53e3e;
    }

    .token-status.used {
        background: #e7f4eb;
        color: #218653;
    }

    .token-status.unused {
        background: #fff5df;
        color: #ae791d;
    }

    .token-actions {
        display: flex;
        gap: 7px;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-token {
        border: none;
        background: #e8f4eb;
        color: #218653;
        padding: 9px 12px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-token:hover {
        background: #d6eddd;
    }

    .btn-cabut {
        border: none;
        background: #fff0f0;
        color: #c53e3e;
        padding: 9px 12px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-cabut:hover {
        background: #fbdede;
    }

    .token-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #91a096 !important;
    }

    .token-empty-icon {
        font-size: 35px;
        margin-bottom: 10px;
    }

    @media(max-width: 850px) {
        .token-stats {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .token-hero {
            padding: 23px 19px;
        }

        .token-hero h1 {
            font-size: 21px;
        }

        .token-hero-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .token-copy {
            flex-direction: column;
        }

        .token-copy button {
            padding: 12px;
        }

        .token-card-header {
            padding: 18px;
        }
    }
</style>

@php
    $totalToken = $daftarToken->count();

    $tokenDicabut = $daftarToken->whereNotNull('dicabut_pada')->count();

    $tokenDigunakan = $daftarToken
        ->whereNull('dicabut_pada')
        ->whereNotNull('digunakan_pada')
        ->count();

    $tokenBelumDigunakan = $daftarToken
        ->whereNull('dicabut_pada')
        ->whereNull('digunakan_pada')
        ->count();

    $daftarToken = $daftarToken->sortBy(function ($token) {
        if ($token->dicabut_pada) {
            return 3;
        }

        if ($token->digunakan_pada) {
            return 2;
        }

        return 1;
    })->values();


    $tokenDicabut = $daftarToken->whereNotNull('dicabut_pada')->count();
    $tokenDigunakan = $daftarToken->whereNull('dicabut_pada')->whereNotNull('digunakan_pada')->count();
    $tokenBelumDigunakan = $daftarToken->whereNull('dicabut_pada')->whereNull('digunakan_pada')->count();
@endphp

<div class="token-page">

    <!-- HEADER -->
    <div class="token-hero">

        <div class="token-hero-content">

            <div>
                <span class="token-label">✦ KEAMANAN AKSES SISWA</span>

                <h1>Pengelolaan Token</h1>

                <p>
                    Kelola token aktivasi perangkat siswa dengan mudah dan aman.
                    Setiap token hanya dapat digunakan pada satu perangkat.
                </p>
            </div>

            <form action="{{ route('admin.token.buat') }}" method="POST">
                @csrf

                <button type="submit" class="btn-token-create">
                    + Buat Token Baru
                </button>
            </form>

        </div>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="token-alert success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="token-alert error">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <!-- TOKEN BARU -->
    @if(session('token_baru'))
        <div class="token-alert warning">

            <h4>✓ Token Berhasil Dibuat!</h4>

            <p>
                Simpan dan berikan token ini kepada siswa yang akan mengaktifkan perangkatnya.
            </p>

            <div class="token-copy">

                <input
                    type="text"
                    id="tokenBaru"
                    value="{{ session('token_baru') }}"
                    readonly
                >

                <button type="button" onclick="salinToken('tokenBaru', this)">
                    Salin Token
                </button>

            </div>

        </div>
    @endif

    <!-- TOKEN DILIHAT -->
    @if(session('token_dilihat'))
        <div class="token-alert warning">

            <h4>Token Perangkat</h4>

            <p>
                Salin token berikut dan berikan kepada siswa yang bersangkutan.
            </p>

            <div class="token-copy">

                <input
                    type="text"
                    id="tokenDilihat"
                    value="{{ session('token_dilihat') }}"
                    readonly
                >

                <button type="button" onclick="salinToken('tokenDilihat', this)">
                    Salin Token
                </button>

            </div>

        </div>
    @endif

    <!-- STATISTIK -->
    <div class="token-stats">

        <div class="token-stat">

            <div class="token-stat-icon"
                 style="background:#e7f4eb;">
                🔑
            </div>

            <div>
                <p>Total Token</p>
                <h2>{{ $totalToken }}</h2>
            </div>

        </div>

        <div class="token-stat">

            <div class="token-stat-icon"
                 style="background:#e6f1ff;">
                ✓
            </div>

            <div>
                <p>Sudah Digunakan</p>
                <h2>{{ $tokenDigunakan }}</h2>
            </div>

        </div>

        <div class="token-stat">

            <div class="token-stat-icon"
                 style="background:#fff3df;">
                ⏳
            </div>

            <div>
                <p>Belum Digunakan</p>
                <h2>{{ $tokenBelumDigunakan }}</h2>
            </div>

        </div>

    </div>

    <!-- DAFTAR TOKEN -->
    <div class="token-card">

        <div class="token-card-header">

            <div>
                <h3>Daftar Token Perangkat</h3>
                <p>Pantau status penggunaan token setiap perangkat siswa.</p>
            </div>

            <span class="token-total">
                {{ $totalToken }} Token
            </span>

        </div>

        <div class="table-responsive">

            <table class="token-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Status</th>
                        <th>Pengguna</th>
                        <th>Tanggal Aktivasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($daftarToken as $token)

                        <tr>

                            <td>
                                <span class="token-number">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            <td>

                                @if($token->dicabut_pada)

                                    <span class="token-status revoked">
                                        ● Dicabut
                                    </span>

                                @elseif($token->digunakan_pada)

                                    <span class="token-status used">
                                        ● Digunakan
                                    </span>

                                @else

                                    <span class="token-status unused">
                                        ● Belum Digunakan
                                    </span>

                                @endif

                            </td>

                            <td>
                                <strong style="color:#405548;">
                                    {{ $token->pengguna?->nama_lengkap ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $token->digunakan_pada?->format('d M Y, H:i') ?? '-' }}
                            </td>

                            <td>

                                @if(!$token->digunakan_pada && !$token->dicabut_pada)

                                    <div class="token-actions">

                                        <form
                                            action="{{ route('admin.token.lihat', $token->token_hash) }}"
                                            method="POST"
                                        >
                                            @csrf

                                            <button type="submit" class="btn-token">
                                                👁 Lihat
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('admin.token.cabut', $token->token_hash) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin mencabut token ini?')"
                                        >
                                            @csrf

                                            <button type="submit" class="btn-cabut">
                                                Cabut
                                            </button>
                                        </form>

                                    </div>

                                @else

                                    <span style="color:#a1ada4;">—</span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="token-empty">
                                <div class="token-empty-icon">🔑</div>
                                <strong>Belum Ada Token</strong>
                                <p style="margin-top:7px;">
                                    Buat token baru untuk mengaktifkan perangkat siswa.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
function salinToken(id, button) {
    const input = document.getElementById(id);

    if (!input) {
        return;
    }

    navigator.clipboard.writeText(input.value)
        .then(() => {
            const teksAwal = button.innerText;

            button.innerText = '✓ Tersalin!';
            
            setTimeout(() => {
                button.innerText = teksAwal;
            }, 1800);
        })
        .catch(() => {
            input.select();
            input.setSelectionRange(0, 99999);

            document.execCommand('copy');

            const teksAwal = button.innerText;
            button.innerText = '✓ Tersalin!';

            setTimeout(() => {
                button.innerText = teksAwal;
            }, 1800);
        });
}
</script>

@endsection
