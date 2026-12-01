
@extends('layouts.admin')

@section('title', 'Kelola Laporan')
@section('page-title', 'Kelola Laporan')

@section('content')

    <!-- HEADER -->
    <div style="margin-bottom:30px;">

        <span style="font-size:11px; font-weight:700; color:#218653; letter-spacing:1px;">
            PENGELOLAAN LAPORAN
        </span>

        <h1 style="font-size:25px; margin:10px 0;">
            Kelola Semua Laporan
        </h1>

        <p class="admin-muted">
            Pilih jenis laporan yang ingin kamu lihat dan kelola.
        </p>

    </div>


    <!-- PILIHAN LAPORAN -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap:22px;">

        <!-- LAPORAN ANONIM -->
        <div class="admin-card" style="padding:28px;">

            <div style="width:55px; height:55px; background:#eaf5ee; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:25px; margin-bottom:20px;">
                👤
            </div>

            <h2 style="font-size:19px; margin-bottom:10px;">
                Laporan Anonim
            </h2>

            <p class="admin-muted" style="line-height:1.7; margin-bottom:22px;">
                Lihat dan kelola laporan dari siswa yang memilih mode anonim.
            </p>

            <div style="padding:15px; background:#f4f8f5; border-radius:11px; margin-bottom:22px;">

                <p class="admin-muted">
                    Total Laporan Anonim
                </p>

                <h2 style="font-size:30px; color:#218653; margin-top:5px;">
                    {{ $totalAnonim }}
                </h2>

            </div>

            <a href="{{ url('/admin/laporan/anonim') }}"
               class="admin-btn"
               style="display:block; text-align:center;">
                Lihat Laporan Anonim →
            </a>

        </div>


        <!-- LAPORAN IDENTITAS -->
        <div class="admin-card" style="padding:28px;">

            <div style="width:55px; height:55px; background:#edf3fc; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:25px; margin-bottom:20px;">
                🪪
            </div>

            <h2 style="font-size:19px; margin-bottom:10px;">
                Laporan Identitas
            </h2>

            <p class="admin-muted" style="line-height:1.7; margin-bottom:22px;">
                Lihat dan kelola laporan dari siswa yang mencantumkan nama lengkap.
            </p>

            <div style="padding:15px; background:#f4f7fc; border-radius:11px; margin-bottom:22px;">

                <p class="admin-muted">
                    Total Laporan Identitas
                </p>

                <h2 style="font-size:30px; color:#3976c6; margin-top:5px;">
                    {{ $totalIdentitas }}
                </h2>

            </div>

            <a href="{{ url('/admin/laporan/identitas') }}"
               class="admin-btn"
               style="display:block; text-align:center; background:#3976c6;">
                Lihat Laporan Identitas →
            </a>

        </div>

    </div>

@endsection
