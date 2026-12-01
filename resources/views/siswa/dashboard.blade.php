@extends('layouts.siswa')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Siswa')

@section('content')


<style>
    .student-dashboard {
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #254B39;
    }

    /* HERO */
    .student-hero {
        position: relative;
        overflow: hidden;
        padding: 36px;
        border-radius: 24px;
        background: linear-gradient(120deg, #245C46, #347A59 65%, #72A77D);
        color: white;
        box-shadow: 0 12px 28px rgba(36, 92, 70, .18);
    }

    .student-hero::before,
    .student-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
    }

    .student-hero::before {
        width: 250px;
        height: 250px;
        right: -65px;
        top: -115px;
    }

    .student-hero::after {
        width: 150px;
        height: 150px;
        right: 145px;
        bottom: -105px;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 620px;
    }

    .hero-label {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 30px;
        background: rgba(255,255,255,.17);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        margin-bottom: 18px;
    }

    .student-hero h1 {
        font-size: 29px;
        font-weight: 800;
        line-height: 1.35;
        margin-bottom: 10px;
        overflow-wrap: anywhere;
    }

    .student-hero p {
        color: rgba(255,255,255,.86);
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .hero-button {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 19px;
        border-radius: 11px;
        background: #F0F7EF;
        color: #245C46;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
    }

    .hero-button:hover {
        background: #DCEBDD;
        transform: translateY(-2px);
    }

    /* JUDUL BAGIAN */
    .student-section-title {
        font-size: 17px;
        font-weight: 800;
        color: #245C46;
        margin-bottom: 5px;
    }

    .student-section-description {
        color: #7D9584;
        font-size: 12px;
        line-height: 1.6;
    }

    /* PROFIL */
    .student-profile {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 23px;
        background: #FFFFFF;
        border: 1px solid #DCEBDD;
        border-radius: 19px;
        box-shadow: 0 5px 18px rgba(36,92,70,.05);
    }

    .profile-avatar {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 17px;
        background: #DCEBDD;
        font-size: 25px;
    }

    .profile-name {
        font-size: 15px;
        font-weight: 800;
        color: #245C46;
        overflow-wrap: anywhere;
    }

    .profile-mode {
        display: inline-block;
        margin-top: 7px;
        padding: 5px 10px;
        border-radius: 20px;
        background: #EAF3E9;
        color: #347A59;
        font-size: 10px;
        font-weight: 700;
    }

    /* MENU */
    .student-menu-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .student-menu-card {
        position: relative;
        display: block;
        min-height: 180px;
        padding: 24px;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid #DCEBDD;
        border-radius: 19px;
        color: inherit;
        text-decoration: none;
        box-shadow: 0 5px 18px rgba(36,92,70,.05);
        transition: .25s;
    }

    .student-menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(36,92,70,.12);
        border-color: #9FC6A6;
    }

    .menu-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        font-size: 25px;
        margin-bottom: 19px;
    }

    .menu-create .menu-icon {
        background: #DCEBDD;
    }

    .menu-chat .menu-icon {
        background: #E4F0E7;
    }

    .student-menu-card h3 {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 8px;
        color: #245C46;
    }

    .student-menu-card p {
        font-size: 12px;
        color: #7D9584;
        line-height: 1.7;
    }

    .menu-arrow {
        position: absolute;
        right: 22px;
        top: 24px;
        color: #57916A;
        font-size: 19px;
    }

    /* LOGOUT */
    .student-logout {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        padding: 21px 23px;
        background: #FFFFFF;
        border: 1px solid #DCEBDD;
        border-radius: 18px;
    }

    .student-logout h3 {
        color: #245C46;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .student-logout p {
        color: #7D9584;
        font-size: 11px;
        line-height: 1.6;
    }

    .logout-button {
        padding: 11px 17px;
        border-radius: 10px;
        border: 1px solid #C9DFCE;
        background: #EDF5ED;
        color: #347A59;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .logout-button:hover {
        background: #DCEBDD;
    }

    /* KODE PEMULIHAN */
    .recovery-card {
        padding: 24px;
        border: 1px solid #BBD7BE;
        border-radius: 19px;
        background: linear-gradient(120deg, #E8F3E8, #F5FAF2);
    }

    .recovery-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .recovery-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: #D2E7D3;
        font-size: 20px;
    }

    .recovery-card h3 {
        color: #245C46;
        font-size: 15px;
        font-weight: 800;
    }

    .recovery-card p {
        color: #64816B;
        font-size: 12px;
        line-height: 1.8;
    }

    .recovery-code {
        margin-top: 17px;
        padding: 17px;
        background: #FFFFFF;
        border: 1px dashed #82B18B;
        border-radius: 12px;
        text-align: center;
        color: #245C46;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: 2px;
        overflow-wrap: anywhere;
    }

    .recovery-warning {
        margin-top: 12px;
        font-size: 10px !important;
        color: #78977C !important;
    }

    /* RESPONSIVE - TETAP SAMA */
    @media (max-width: 650px) {
        .student-hero {
            padding: 27px 22px;
            border-radius: 19px;
        }

        .student-hero h1 {
            font-size: 23px;
        }

        .student-menu-grid {
            grid-template-columns: 1fr;
        }

        .student-menu-card {
            min-height: 155px;
        }

        .student-profile {
            padding: 18px;
        }

        .student-logout {
            align-items: flex-start;
            flex-direction: column;
        }

        .logout-button {
            width: 100%;
        }

        .recovery-card {
            padding: 19px;
        }
    }
</style>

<div class="student-dashboard">

    <!-- SAMBUTAN -->
    <section class="student-hero">
        <div class="hero-content">

            <span class="hero-label">
                ✦ RUANG SUARA SISWA
            </span>

            <h1>
                Halo,
                @if ($pengguna->mode_login === 'identitas')
                    {{ $pengguna->nama_lengkap }}
                @else
                    Pelapor-{{ str_pad($pengguna->id_pengguna, 3, '0', STR_PAD_LEFT) }}
                @endif
                👋
            </h1>

            <p>
                Setiap cerita dan pendapatmu berarti.
                Sampaikan laporan, ide, maupun masukan untuk
                menciptakan lingkungan kelas yang lebih baik.
            </p>

            <a href="{{ url('/siswa/buat-laporan') }}" class="hero-button">
                <span>＋</span> Buat Laporan
            </a>

        </div>
    </section>

    <!-- INFORMASI PENGGUNA -->
    <section>
        <div style="margin-bottom: 13px;">
            <h3 class="student-section-title">Informasi Pengguna</h3>
            <p class="student-section-description">
                Informasi akun yang sedang kamu gunakan.
            </p>
        </div>

        <div class="student-profile">

            <div class="profile-avatar">👤</div>

            <div>
                <p class="profile-name">
                    @if ($pengguna->mode_login === 'identitas')
                        {{ $pengguna->nama_lengkap }}
                    @else
                        Pelapor-{{ str_pad($pengguna->id_pengguna, 3, '0', STR_PAD_LEFT) }}
                    @endif
                </p>

                <span class="profile-mode">
                    ● MODE {{ $pengguna->mode_login === 'identitas' ? 'IDENTITAS' : 'ANONIM' }}
                </span>
            </div>

        </div>
    </section>

    <!-- MENU UTAMA -->
    <section>
        <div style="margin-bottom: 14px;">
            <h3 class="student-section-title">Menu Utama</h3>
            <p class="student-section-description">
                Mulai sampaikan pendapat atau lihat percakapanmu.
            </p>
        </div>

        <div class="student-menu-grid">

            <a href="{{ url('/siswa/buat-laporan') }}"
               class="student-menu-card menu-create">

                <span class="menu-arrow">↗</span>

                <div class="menu-icon">✏️</div>

                <h3>Buat Laporan</h3>

                <p>
                    Sampaikan keluhan, ide, dan masukan
                    secara langsung kepada wali kelas.
                </p>

            </a>

            <a href="{{ url('/siswa/laporan') }}"
               class="student-menu-card menu-chat">

                <span class="menu-arrow">↗</span>

                <div class="menu-icon">💬</div>

                <h3>Laporan Saya</h3>

                <p>
                    Lihat laporan dan lanjutkan percakapan
                    dengan wali kelas.
                </p>

            </a>

        </div>
    </section>

    <!-- KODE PEMULIHAN AKUN -->
    @if (session('kode_pemulihan'))
        <section class="recovery-card">

            <div class="recovery-heading">
                <div class="recovery-icon">🔐</div>

                <h3>Simpan Kode Pemulihan Akun</h3>
            </div>

            <p>
                Kode ini digunakan untuk memulihkan akun dan
                riwayat percakapan jika kamu berganti perangkat.
                Simpan baik-baik dan jangan berikan kepada orang lain.
            </p>

            <div class="recovery-code">
                {{ session('kode_pemulihan') }}
            </div>

            <p class="recovery-warning">
                ⚠ Kode ini hanya ditampilkan satu kali. Pastikan kamu sudah menyimpannya.
            </p>

        </section>
    @endif

    <!-- LOGOUT -->
    <section class="student-logout">

        <div>
            <h3>Keluar dari Akun</h3>

            <p>
                Akun dan riwayat laporanmu tetap tersimpan.
            </p>
        </div>

        <form action="{{ route('siswa.logout') }}" method="POST"
              onsubmit="return confirm('Yakin ingin keluar dari akun?')">
            @csrf

            <button type="submit" class="logout-button">
                ↪ Keluar dari Akun
            </button>
        </form>

    </section>

</div>



@endsection
