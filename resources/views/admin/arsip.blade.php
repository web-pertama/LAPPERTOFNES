
@extends('layouts.admin')

@section('title', 'Arsip Percakapan')
@section('page-title', 'Arsip Percakapan')

@section('content')

<style>
    .archive-page {
        display: flex;
        flex-direction: column;
        gap: 23px;
    }

    /* HERO */
    .archive-hero {
        position: relative;
        overflow: hidden;
        padding: 29px;
        border-radius: 19px;
        color: white;
        background: linear-gradient(120deg, #174b35, #218653, #49a979);
        box-shadow: 0 9px 25px rgba(23,107,64,.12);
    }

    .archive-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        right: -65px;
        top: -125px;
    }

    .archive-hero-content {
        position: relative;
        z-index: 1;
    }

    .archive-label {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        background: rgba(255,255,255,.15);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 13px;
    }

    .archive-hero h1 {
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .archive-hero p {
        color: rgba(255,255,255,.82);
        font-size: 11px;
        line-height: 1.8;
        max-width: 540px;
    }

    /* STATISTIK */
    .archive-summary {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 15px;
    }

    .archive-stat {
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 15px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
    }

    .archive-stat-icon {
        width: 49px;
        height: 49px;
        border-radius: 14px;
        background: #e7f4eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        flex-shrink: 0;
    }

    .archive-stat p {
        font-size: 10px;
        color: #87968c;
        margin-bottom: 5px;
    }

    .archive-stat h2 {
        color: #218653;
        font-size: 25px;
        font-weight: 800;
    }

    .archive-stat small {
        color: #91a096;
        font-size: 9px;
    }

    /* DAFTAR */
    .archive-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 15px;
    }

    .archive-section-heading h3 {
        font-size: 16px;
        color: #263b30;
    }

    .archive-section-heading p {
        font-size: 10px;
        color: #91a096;
    }

    .archive-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .archive-card {
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
        transition: .2s;
        min-width: 0;
    }

    .archive-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(35,75,48,.08);
        border-color: #cfe4d4;
    }

    .archive-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 15px;
    }

    .archive-badge {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
    }

    .archive-badge-status {
        background: #edf2ee;
        color: #64776a;
    }

    .archive-badge-priority {
        background: #fff2df;
        color: #c47a19;
    }

    .archive-card h3 {
        color: #263b30;
        font-size: 15px;
        line-height: 1.5;
        margin-bottom: 9px;
        overflow-wrap: anywhere;
    }

    .archive-description {
        color: #718078;
        font-size: 11px;
        line-height: 1.8;
        margin-bottom: 17px;
        overflow-wrap: anywhere;
    }

    /* INFORMASI */
    .archive-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        padding: 15px 0;
        border-top: 1px solid #eaf0eb;
        border-bottom: 1px solid #eaf0eb;
    }

    .archive-info-item small {
        display: block;
        color: #91a096;
        font-size: 9px;
        margin-bottom: 6px;
    }

    .archive-info-item p {
        color: #405548;
        font-size: 10px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* TOMBOL */
    .archive-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
        margin-top: 17px;
    }

    .archive-btn {
        flex: 1;
        min-width: 120px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        border: none;
        border-radius: 9px;
        padding: 11px 13px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .archive-btn-detail {
        background: #218653;
        color: white;
    }

    .archive-btn-detail:hover {
        background: #176b40;
    }

    .archive-btn-restore {
        background: #e8f4eb;
        color: #218653;
        border: 1px solid #cce6d4;
    }

    .archive-btn-restore:hover {
        background: #d6eddd;
    }

    /* KOSONG */
    .archive-empty {
        background: white;
        border: 1px solid #e5eee7;
        border-radius: 17px;
        padding: 55px 20px;
        text-align: center;
        box-shadow: 0 5px 18px rgba(35,75,48,.035);
    }

    .archive-empty-icon {
        width: 75px;
        height: 75px;
        border-radius: 22px;
        background: #eaf5ee;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 17px;
        font-size: 34px;
    }

    .archive-empty h3 {
        color: #263b30;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .archive-empty p {
        color: #91a096;
        font-size: 11px;
        line-height: 1.7;
    }

    @media(max-width: 900px) {
        .archive-list {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .archive-hero {
            padding: 23px 19px;
        }

        .archive-hero h1 {
            font-size: 21px;
        }

        .archive-summary {
            grid-template-columns: 1fr;
        }

        .archive-card {
            padding: 17px;
        }

        .archive-info {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>

<div class="archive-page">

    <!-- HEADER -->
    <div class="archive-hero">

        <div class="archive-hero-content">

            <span class="archive-label">
                ✦ PENYIMPANAN PERCAKAPAN
            </span>

            <h1>Arsip Percakapan</h1>

            <p>
                Simpan dan kelola percakapan laporan siswa yang sudah selesai.
                Riwayat tetap tersimpan dan dapat dikembalikan kapan saja.
            </p>

        </div>

    </div>

    <!-- RINGKASAN -->
    <div class="archive-summary">

        <div class="archive-stat">

            <div class="archive-stat-icon">
                📦
            </div>

            <div>
                <p>Total Percakapan Diarsipkan</p>

                <h2>{{ $laporan->count() }}</h2>

                <small>Seluruh riwayat laporan yang tersimpan</small>
            </div>

        </div>

        <div class="archive-stat">

            <div class="archive-stat-icon"
                 style="background:#e8f0ff;">
                🔒
            </div>

            <div>
                <p>Status Penyimpanan</p>

                <h2 style="font-size:19px; color:#4774b8;">
                    Tersimpan
                </h2>

                <small>Riwayat percakapan tidak dihapus</small>
            </div>

        </div>

    </div>

    <!-- JUDUL DAFTAR -->
    <div>

        <div class="archive-section-heading">

            <div>
                <h3>Daftar Arsip</h3>
                <p>Riwayat percakapan yang telah diarsipkan wali kelas.</p>
            </div>

            <p>Diurutkan berdasarkan pengarsipan terbaru</p>

        </div>

        <!-- DAFTAR KARTU -->
        @forelse ($laporan as $item)

            <div class="archive-list">

                <div class="archive-card">

                    <!-- BADGE -->
                    <div class="archive-badges">

                        <span class="archive-badge"
                              style="
                                background:{{ $item->kategori->warna }}18;
                                color:{{ $item->kategori->warna }};
                              ">
                            {{ $item->kategori->nama_kategori }}
                        </span>

                        @if ($item->prioritas_khusus)
                            <span class="archive-badge archive-badge-priority">
                                ★ Prioritas Khusus
                            </span>
                        @endif

                        <span class="archive-badge archive-badge-status">
                            📦 Diarsipkan
                        </span>

                    </div>

                    <!-- JUDUL -->
                    <h3>{{ $item->judul }}</h3>

                    <!-- ISI -->
                    <p class="archive-description">
                        {{ \Illuminate\Support\Str::limit($item->isi_laporan, 180) }}
                    </p>

                    <!-- INFORMASI -->
                    <div class="archive-info">

                        <div class="archive-info-item">
                            <small>Pelapor</small>

                            <p>
                                {{ $item->pengguna->nama_lengkap ?? 'Pelapor-' . str_pad($item->id_pengguna, 3, '0', STR_PAD_LEFT) }}
                            </p>
                        </div>

                        <div class="archive-info-item">
                            <small>Tanggal Laporan</small>

                            <p>
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div class="archive-info-item">
                            <small>Tanggal Diarsipkan</small>

                            <p>
                                {{ $item->diarsipkan_pada->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div class="archive-info-item">
                            <small>ID Percakapan</small>

                            <p>
                                #{{ $item->id_laporan }}
                            </p>
                        </div>

                    </div>

                    <!-- AKSI -->
                    <div class="archive-actions">

                        <a href="{{ url('/admin/laporan/' . $item->id_laporan) }}"
                           class="archive-btn archive-btn-detail">
                            Lihat Percakapan →
                        </a>

                        <form
                            action="{{ route('admin.laporan.buka-arsip', $item->id_laporan) }}"
                            method="POST"
                            style="flex:1; min-width:120px;"
                            onsubmit="return confirm('Kembalikan percakapan ini ke daftar laporan aktif?')"
                        >
                            @csrf

                            <button type="submit"
                                    class="archive-btn archive-btn-restore"
                                    style="width:100%;">
                                ↩ Buka Kembali
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <!-- KOSONG -->
            <div class="archive-empty">

                <div class="archive-empty-icon">
                    📭
                </div>

                <h3>Belum Ada Arsip</h3>

                <p>
                    Percakapan yang sudah diarsipkan akan muncul di halaman ini.
                    Kamu bisa menyimpannya tanpa menghapus riwayat laporan siswa.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
