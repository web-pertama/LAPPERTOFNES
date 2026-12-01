
@extends('layouts.siswa')

@section('title', 'Laporan Saya')
@section('page-title', 'Laporan Saya')

@section('content')


<style>
    .reports-page {
        display: flex;
        flex-direction: column;
        gap: 23px;
        color: #254B39;
    }

    .reports-hero {
        position: relative;
        overflow: hidden;
        padding: 29px;
        border-radius: 21px;
        background: linear-gradient(120deg, #245C46, #347A59 75%, #72A77D);
        border: 1px solid #347A59;
    }

    .reports-hero::after {
        content: "💬";
        position: absolute;
        right: 35px;
        top: 25px;
        font-size: 65px;
        opacity: .15;
        transform: rotate(-12deg);
    }

    .reports-label {
        display: inline-block;
        color: #DCEBDD;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 11px;
    }

    .reports-hero h2 {
        color: #FFFFFF;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .reports-hero p {
        max-width: 480px;
        color: #E1F0E3;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 18px;
    }

    .reports-create-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 16px;
        background: #F0F7EF;
        color: #245C46;
        text-decoration: none;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        transition: .2s;
    }

    .reports-create-button:hover {
        background: #DCEBDD;
        transform: translateY(-2px);
    }

    .reports-summary {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 21px;
        background: #FFFFFF;
        border: 1px solid #DCEBDD;
        border-radius: 17px;
        box-shadow: 0 5px 18px rgba(36,92,70,.05);
    }

    .summary-icon {
        width: 51px;
        height: 51px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #DCEBDD;
        font-size: 23px;
    }

    .summary-label {
        color: #829889;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .summary-number {
        color: #245C46;
        font-size: 27px;
        font-weight: 800;
    }

    .reports-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
    }

    .reports-heading h3 {
        color: #245C46;
        font-size: 16px;
        font-weight: 800;
    }

    .reports-heading span {
        color: #829889;
        font-size: 11px;
    }

    .reports-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .report-card {
        position: relative;
        overflow: hidden;
        padding: 22px;
        background: #FFFFFF;
        border: 1px solid #DCEBDD;
        border-radius: 18px;
        box-shadow: 0 5px 18px rgba(36,92,70,.045);
        transition: .23s;
    }

    .report-card:hover {
        border-color: #A8CBAE;
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(36,92,70,.09);
    }

    .report-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .report-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .report-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .report-card h3 {
        margin-bottom: 9px;
        font-size: 16px;
        font-weight: 800;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .report-title-link {
        color: #245C46;
        text-decoration: none;
    }

    .report-title-link:hover {
        color: #57916A;
    }

    .report-description {
        color: #788F7E;
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
        margin-bottom: 18px;
    }

    .report-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 15px;
        border-top: 1px solid #E7EFE6;
    }

    .report-date {
        color: #8DA091;
        font-size: 10px;
    }

    .report-open-button {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 13px;
        border-radius: 9px;
        background: #EAF3E9;
        color: #347A59;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: .2s;
    }

    .report-open-button:hover {
        background: #347A59;
        color: white;
    }

    .reports-empty {
        padding: 48px 20px;
        text-align: center;
        background: #FFFFFF;
        border: 1px dashed #AFCDB2;
        border-radius: 20px;
    }

    .empty-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        background: #EAF3E9;
        border-radius: 22px;
        font-size: 32px;
    }

    .reports-empty h3 {
        color: #245C46;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .reports-empty p {
        max-width: 350px;
        margin: 0 auto 19px;
        color: #829889;
        font-size: 12px;
        line-height: 1.8;
    }

    @media (max-width: 600px) {
        .reports-hero {
            padding: 24px 20px;
        }

        .reports-hero h2 {
            font-size: 21px;
        }

        .reports-hero::after {
            right: 17px;
            top: 18px;
            font-size: 48px;
        }

        .report-card {
            padding: 18px;
        }

        .report-footer {
            align-items: flex-start;
        }

        .report-open-button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="reports-page">

    <!-- HEADER -->
    <section class="reports-hero">

        <span class="reports-label">
            ✦ RUANG CERITA DAN ASPIRASI
        </span>

        <h2>Semua Laporan Saya</h2>

        <p>
            Semua laporan yang kamu kirim tersimpan di sini.
            Kamu bisa membuka kembali percakapan dan melanjutkannya
            bersama wali kelas.
        </p>

        <a href="{{ url('/siswa/buat-laporan') }}"
           class="reports-create-button">
            ＋ Buat Laporan Baru
        </a>

    </section>

    <!-- JUMLAH LAPORAN -->
    <section class="reports-summary">

        <div class="summary-icon">📋</div>

        <div>
            <p class="summary-label">Total Laporan Saya</p>

            <h2 class="summary-number">
                {{ $laporan->count() }}
            </h2>
        </div>

    </section>

    <!-- DAFTAR LAPORAN -->
    <section>

        <div class="reports-heading">
            <h3>Daftar Laporan</h3>

            <span>
                {{ $laporan->count() }} laporan
            </span>
        </div>

        <div class="reports-list">

            @forelse ($laporan as $item)

                <article class="report-card">

                    <!-- KATEGORI DAN PRIORITAS -->
                    <div class="report-top">

                        <div class="report-badges">

                            <span class="report-badge"
                                style="
                                    color: {{ $item->kategori->warna }};
                                    background: {{ $item->kategori->warna }}18;
                                ">
                                {{ $item->kategori->nama_kategori }}
                            </span>

                            @if ($item->prioritas_khusus)
                                <span class="report-badge"
                                    style="background:#fff1dc; color:#c18432;">
                                    ★ Prioritas Khusus
                                </span>
                            @endif

                        </div>

                    </div>

                    <!-- JUDUL -->
                    <h3>
                        <a href="{{ url('/siswa/laporan/' . $item->id_laporan) }}"
                           class="report-title-link">
                            {{ $item->judul }}
                        </a>
                    </h3>

                    <!-- ISI LAPORAN -->
                    <p class="report-description">
                        {{ \Illuminate\Support\Str::limit($item->isi_laporan, 180) }}
                    </p>

                    <!-- FOOTER -->
                    <div class="report-footer">

                        <small class="report-date">
                            🕒 Dibuat {{ $item->created_at->format('d M Y, H:i') }}
                        </small>

                        <a href="{{ url('/siswa/laporan/' . $item->id_laporan) }}"
                           class="report-open-button">
                            Buka Percakapan →
                        </a>

                    </div>

                </article>

            @empty

                <!-- BELUM ADA LAPORAN -->
                <div class="reports-empty">

                    <div class="empty-icon">📭</div>

                    <h3>Belum Ada Laporan</h3>

                    <p>
                        Kamu belum mengirim laporan.
                        Yuk, sampaikan cerita atau pendapat pertamamu
                        kepada wali kelas.
                    </p>

                    <a href="{{ url('/siswa/buat-laporan') }}"
                       class="reports-create-button">
                        ＋ Buat Laporan Pertama
                    </a>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
