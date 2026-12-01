@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Wali Kelas')

@section('content')

<style>
    .dashboard-page {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    /* HERO */
    .dashboard-hero {
        position: relative;
        overflow: hidden;
        padding: 32px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(120deg, #174b35, #218653 65%, #42a875);
        box-shadow: 0 10px 25px rgba(23, 107, 64, .13);
    }

    .dashboard-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -55px;
        top: -100px;
        border-radius: 50%;
        background: rgba(255,255,255,.09);
    }

    .dashboard-hero::before {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: 105px;
        bottom: -100px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-label {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        background: rgba(255,255,255,.15);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-bottom: 17px;
    }

    .dashboard-hero h1 {
        font-size: 27px;
        margin-bottom: 9px;
        font-weight: 800;
    }

    .dashboard-hero p {
        color: rgba(255,255,255,.8);
        font-size: 13px;
        line-height: 1.7;
    }

    /* SECTION */
    .dashboard-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .dashboard-heading h3 {
        font-size: 17px;
        color: #263b30;
        margin-bottom: 5px;
    }

    .dashboard-heading p {
        color: #829188;
        font-size: 12px;
    }

    /* STATISTIK */
    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        background: white;
        border: 1px solid #e6eee8;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 5px 18px rgba(35,75,48,.04);
        transition: .25s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(35,75,48,.09);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 21px;
    }

    .stat-tag {
        font-size: 10px;
        font-weight: 700;
        padding: 6px 9px;
        border-radius: 20px;
    }

    .stat-number {
        font-size: 31px;
        font-weight: 800;
        margin-bottom: 5px;
        color: #263b30;
    }

    .stat-description {
        font-size: 12px;
        color: #829188;
    }

    .stat-green .stat-icon {
        background: #e4f4e9;
        color: #218653;
    }

    .stat-green .stat-tag {
        background: #eaf5ee;
        color: #218653;
    }

    .stat-orange .stat-icon {
        background: #fff0dc;
        color: #e58b28;
    }

    .stat-orange .stat-tag {
        background: #fff5e8;
        color: #c47a19;
    }

    .stat-blue .stat-icon {
        background: #e8f1ff;
        color: #4285c5;
    }

    .stat-blue .stat-tag {
        background: #edf4ff;
        color: #4285c5;
    }

    /* LAPORAN TERBARU */
    .recent-panel {
        background: white;
        border: 1px solid #e6eee8;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(35,75,48,.04);
    }

    .recent-list {
        margin-top: 20px;
    }

    .recent-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 19px 0;
        border-top: 1px solid #edf2ee;
    }

    .recent-info {
        flex: 1;
        min-width: 0;
    }

    .recent-badges {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .recent-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .recent-item h4 {
        font-size: 14px;
        color: #263b30;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .recent-meta {
        color: #829188;
        font-size: 11px;
        line-height: 1.8;
    }

    .recent-link {
        flex-shrink: 0;
        text-decoration: none;
        background: #eaf5ee;
        color: #218653;
        padding: 10px 13px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .recent-link:hover {
        background: #218653;
        color: white;
    }

    .dashboard-all-link {
        display: inline-block;
        text-decoration: none;
        color: white;
        background: #218653;
        padding: 11px 16px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .dashboard-all-link:hover {
        background: #176b40;
    }

    .recent-empty {
        text-align: center;
        padding: 45px 15px;
        background: #f6faf7;
        border-radius: 13px;
        margin-top: 20px;
    }

    .recent-empty-icon {
        font-size: 38px;
        margin-bottom: 12px;
    }

    .recent-empty h4 {
        color: #263b30;
        margin-bottom: 7px;
        font-size: 14px;
    }

    .recent-empty p {
        color: #829188;
        font-size: 12px;
    }

    @media (max-width: 900px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .dashboard-hero {
            padding: 25px 20px;
        }

        .dashboard-hero h1 {
            font-size: 22px;
        }

        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .recent-panel {
            padding: 18px;
        }

        .recent-item {
            align-items: flex-start;
        }

        .recent-link {
            padding: 9px 10px;
        }

        .stat-card {
            padding: 19px;
        }
    }
</style>

<div class="dashboard-page">

    <!-- HERO -->
    <div class="dashboard-hero">
        <div class="hero-content">

            <span class="hero-label">
                ✦ RUANG PENGELOLAAN LAPORAN
            </span>

            <h1>Selamat Datang, Wali Kelas! 👋</h1>

            <p>
                Senang melihatmu kembali. Pantau laporan siswa,
                kelola percakapan, dan ciptakan lingkungan kelas
                yang lebih baik melalui LAPPERTOFNES.
            </p>

        </div>
    </div>

    <!-- JUDUL STATISTIK -->
    <div class="dashboard-heading">
        <div>
            <h3>Ringkasan Dashboard</h3>
            <p>Informasi laporan yang sedang dikelola.</p>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="dashboard-stats">

        <div class="stat-card stat-green">

            <div class="stat-top">
                <div class="stat-icon">📋</div>
                <span class="stat-tag">LAPORAN</span>
            </div>

            <div class="stat-number">{{ $total }}</div>

            <p class="stat-description">
                Total laporan aktif siswa
            </p>

        </div>

        <div class="stat-card stat-orange">

            <div class="stat-top">
                <div class="stat-icon">⭐</div>
                <span class="stat-tag">PENTING</span>
            </div>

            <div class="stat-number">{{ $prioritas }}</div>

            <p class="stat-description">
                Laporan prioritas khusus
            </p>

        </div>

        <div class="stat-card stat-blue">

            <div class="stat-top">
                <div class="stat-icon">🗂️</div>
                <span class="stat-tag">KATEGORI</span>
            </div>

            <div class="stat-number">5</div>

            <p class="stat-description">
                Kategori laporan tersedia
            </p>

        </div>

    </div>

    <!-- LAPORAN TERBARU -->
    <div class="recent-panel">

        <div class="dashboard-heading">

            <div>
                <h3>Aktivitas Laporan Terbaru</h3>
                <p>Lima percakapan terbaru dari siswa.</p>
            </div>

            <a href="{{ url('/admin/laporan') }}" class="dashboard-all-link">
                Kelola Semua →
            </a>

        </div>

        <div class="recent-list">

            @forelse ($laporanTerbaru as $item)

                <div class="recent-item">

                    <div class="recent-info">

                        <div class="recent-badges">

                            <span class="recent-badge"
                                style="
                                    background: {{ $item->kategori->warna }}18;
                                    color: {{ $item->kategori->warna }};
                                ">
                                {{ $item->kategori->nama_kategori }}
                            </span>

                            @if ($item->prioritas_khusus)
                                <span class="recent-badge"
                                    style="background:#fff2df; color:#c47a19;">
                                    ★ Prioritas Khusus
                                </span>
                            @endif

                        </div>

                        <h4>{{ $item->judul }}</h4>

                        <p class="recent-meta">
                            👤
                            {{ $item->pengguna->nama_lengkap ?? 'Pelapor-' . str_pad($item->id_pengguna, 3, '0', STR_PAD_LEFT) }}

                            <br>

                            🕒
                            {{ $item->created_at->format('d M Y, H:i') }}
                        </p>

                    </div>

                    <a href="{{ url('/admin/laporan/' . $item->id_laporan) }}"
                       class="recent-link">
                        Lihat Detail →
                    </a>

                </div>

            @empty

                <div class="recent-empty">

                    <div class="recent-empty-icon">📭</div>

                    <h4>Belum Ada Laporan</h4>

                    <p>
                        Belum ada laporan yang dikirim oleh siswa.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
