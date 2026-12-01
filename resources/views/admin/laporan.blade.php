
@extends('layouts.admin')

@section('title', 'Kelola Laporan')
@section('page-title', 'Kelola Laporan')

@section('content')

<style>
    .laporan-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* HEADER */
    .laporan-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 19px;
        color: white;
        background: linear-gradient(120deg, #174b35, #218653, #42a875);
        box-shadow: 0 9px 25px rgba(23, 107, 64, .12);
    }

    .laporan-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        border-radius: 50%;
        right: -50px;
        top: -105px;
        background: rgba(255,255,255,.09);
    }

    .laporan-hero-content {
        position: relative;
        z-index: 1;
    }

    .laporan-hero-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }

    .laporan-hero h1 {
        font-size: 25px;
        margin-bottom: 8px;
        font-weight: 800;
    }

    .laporan-hero p {
        color: rgba(255,255,255,.82);
        font-size: 12px;
        line-height: 1.7;
    }

    /* RINGKASAN */
    .laporan-summary {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 17px;
    }

    .summary-card {
        display: flex;
        align-items: center;
        gap: 17px;
        background: white;
        padding: 22px;
        border: 1px solid #e6eee8;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
    }

    .summary-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #e5f3e9;
        font-size: 24px;
    }

    .summary-card h2 {
        color: #218653;
        font-size: 27px;
        margin-top: 5px;
    }

    .summary-card p {
        font-size: 11px;
        color: #829188;
    }

    /* JUDUL DAFTAR */
    .laporan-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .laporan-section-heading h3 {
        font-size: 17px;
        color: #263b30;
        margin-bottom: 5px;
    }

    .laporan-section-heading p {
        color: #829188;
        font-size: 11px;
    }

    .laporan-count {
        background: #e5f3e9;
        color: #218653;
        border-radius: 20px;
        padding: 8px 13px;
        font-size: 11px;
        font-weight: 700;
    }

    /* GRID LAPORAN */
    .laporan-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .laporan-item {
        position: relative;
        overflow: hidden;
        background: white;
        border: 1px solid #e6eee8;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
        transition: .25s;
    }

    .laporan-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 11px 25px rgba(35,75,48,.08);
        border-color: #c9e4d2;
    }

    .laporan-item::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--kategori-color, #218653);
    }

    .laporan-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 15px;
    }

    .laporan-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .laporan-item h3 {
        font-size: 15px;
        color: #263b30;
        line-height: 1.5;
        margin-bottom: 9px;
        overflow-wrap: anywhere;
    }

    .laporan-description {
        color: #829188;
        font-size: 12px;
        line-height: 1.8;
        min-height: 44px;
        overflow-wrap: anywhere;
    }

    /* INFORMASI */
    .laporan-info {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px 0;
        margin-top: 17px;
        border-top: 1px solid #edf2ee;
    }

    .laporan-info-label {
        color: #98a49c;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .laporan-info-value {
        color: #405548;
        font-size: 11px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* TOMBOL */
    .laporan-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 14px;
        border-top: 1px solid #edf2ee;
    }

    .laporan-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: white;
        background: #218653;
        padding: 11px 15px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .laporan-detail-btn:hover {
        background: #176b40;
        transform: translateY(-2px);
    }

    /* EMPTY STATE */
    .laporan-empty {
        background: white;
        border: 1px solid #e6eee8;
        border-radius: 17px;
        padding: 55px 20px;
        text-align: center;
    }

    .laporan-empty-icon {
        font-size: 42px;
        margin-bottom: 15px;
    }

    .laporan-empty h3 {
        color: #263b30;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .laporan-empty p {
        color: #829188;
        font-size: 12px;
    }

    @media (max-width: 900px) {
        .laporan-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .laporan-hero {
            padding: 24px 20px;
        }

        .laporan-hero h1 {
            font-size: 21px;
        }

        .laporan-summary {
            grid-template-columns: 1fr;
        }

        .summary-card {
            padding: 18px;
        }

        .laporan-item {
            padding: 18px;
        }
    }
</style>

<div class="laporan-page">

    <!-- HEADER -->
    <div class="laporan-hero">

        <div class="laporan-hero-content">

            <span class="laporan-hero-label">
                ✦ PENGELOLAAN LAPORAN SISWA
            </span>

            <h1>Semua Laporan 📋</h1>

            <p>
                Pantau, baca, dan tanggapi setiap laporan siswa.
                Dengarkan aspirasi mereka untuk menciptakan lingkungan
                kelas yang lebih baik.
            </p>

        </div>

    </div>

    <!-- RINGKASAN -->
    <div class="laporan-summary">

        <div class="summary-card">

            <div class="summary-icon">
                📥
            </div>

            <div>
                <p>Total Laporan Aktif</p>
                <h2>{{ $laporan->count() }}</h2>
            </div>

        </div>

        <div class="summary-card">

            <div class="summary-icon"
                 style="background:#fff2df;">
                💬
            </div>

            <div>
                <p>Ruang Percakapan</p>
                <h2>{{ $laporan->count() }}</h2>
            </div>

        </div>

    </div>

    <!-- JUDUL DAFTAR -->
    <div class="laporan-section-heading">

        <div>
            <h3>Daftar Laporan</h3>
            <p>Percakapan yang sedang dikelola wali kelas.</p>
        </div>

        <span class="laporan-count">
            {{ $laporan->count() }} Laporan
        </span>

    </div>

    <!-- DAFTAR LAPORAN -->
    @forelse ($laporan as $item)

        <div class="laporan-grid">

            <div class="laporan-item"
                 style="--kategori-color: {{ $item->kategori->warna ?? '#218653' }};">

                <!-- BADGE -->
                <div class="laporan-badges">

                    <span class="laporan-badge"
                        style="
                            background: {{ $item->kategori->warna ?? '#218653' }}18;
                            color: {{ $item->kategori->warna ?? '#218653' }};
                        ">
                        {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                    </span>

                    @if ($item->prioritas_khusus)
                        <span class="laporan-badge"
                              style="background:#fff2df; color:#c47a19;">
                            ★ Prioritas Khusus
                        </span>
                    @endif

                </div>

                <!-- JUDUL -->
                <h3>{{ $item->judul }}</h3>

                <!-- ISI -->
                <p class="laporan-description">
                    {{ \Illuminate\Support\Str::limit($item->isi_laporan, 150) }}
                </p>

                <!-- INFORMASI -->
                <div class="laporan-info">

                    <div>
                        <p class="laporan-info-label">PELAPOR</p>

                        <p class="laporan-info-value">
                            {{ $item->pengguna->nama_lengkap ?? 'Pelapor-' . str_pad($item->id_pengguna, 3, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>

                    <div>
                        <p class="laporan-info-label">TANGGAL LAPORAN</p>

                        <p class="laporan-info-value">
                            {{ $item->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                </div>

                <!-- DETAIL -->
                <div class="laporan-footer">

                    <a href="{{ url('/admin/laporan/' . $item->id_laporan) }}"
                       class="laporan-detail-btn">
                        Buka Percakapan <span>→</span>
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="laporan-empty">

            <div class="laporan-empty-icon">📭</div>

            <h3>Belum Ada Laporan</h3>

            <p>
                Belum ada laporan aktif yang dikirim oleh siswa.
            </p>

        </div>

    @endforelse

</div>

@endsection
