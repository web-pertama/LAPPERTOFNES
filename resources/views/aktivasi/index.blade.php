<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aktivasi Siswa | LAPPERTOFNES</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: #f3f8f4;
            color: #263b30;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .activation-container {
            width: 100%;
            max-width: 1000px;
            min-height: 570px;
            background: white;
            border-radius: 22px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(34, 83, 51, 0.09);
        }

        .left-panel {
            background: linear-gradient(145deg, #176b40, #278b57);
            color: white;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .brand span {
            color: #b9e9c9;
        }

        .welcome-content {
            margin: 65px 0;
        }

        .welcome-content .tagline {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #b9e9c9;
            margin-bottom: 20px;
        }

        .welcome-content h1 {
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .welcome-content p {
            color: #e0f1e5;
            font-size: 14px;
            line-height: 1.8;
        }

        .left-footer {
            font-size: 11px;
            color: #d1eadd;
        }

        .right-panel {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 28px;
        }

        .form-heading h2 {
            font-size: 25px;
            margin-bottom: 9px;
        }

        .form-heading p {
            color: #849188;
            font-size: 13px;
            line-height: 1.6;
        }

        .field-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
            display: block;
        }

        .mode-options,
        .process-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 22px;
        }

        .mode-option,
        .process-option {
            border: 1px solid #e2ebe4;
            border-radius: 12px;
            padding: 15px 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .mode-option:has(input:checked),
        .process-option:has(input:checked) {
            background: #edf7f0;
            border-color: #278653;
        }

        .mode-option input,
        .process-option input {
            accent-color: #218653;
            margin-right: 5px;
        }

        .mode-option strong,
        .process-option strong {
            display: block;
            font-size: 12px;
            margin: 9px 0 5px;
        }

        .mode-option small,
        .process-option small {
            display: block;
            color: #849188;
            font-size: 10px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e0e9e2;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: #278653;
            box-shadow: 0 0 0 3px rgba(39, 134, 83, 0.08);
        }

        .error-box {
            background: #fff0f0;
            color: #bd4545;
            border-radius: 9px;
            padding: 12px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .success-box {
            background: #e9f7ed;
            color: #218653;
            border-radius: 9px;
            padding: 12px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .activate-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #218653;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .activate-btn:hover {
            background: #176b40;
            transform: translateY(-1px);
        }

        .admin-link {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: #849188;
        }

        .admin-link a {
            color: #218653;
            font-weight: 700;
            text-decoration: none;
        }

        .admin-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 750px) {
            body {
                padding: 15px;
            }

            .activation-container {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .left-panel {
                min-height: 230px;
                padding: 28px;
            }

            .welcome-content {
                margin: 35px 0;
            }

            .welcome-content h1 {
                font-size: 25px;
            }

            .left-footer {
                display: none;
            }

            .right-panel {
                padding: 30px 25px;
            }
        }

        @media (max-width: 380px) {
            .mode-options,
            .process-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="activation-container">

    <!-- BAGIAN KIRI -->
    <div class="left-panel">

        <div class="brand">
            LAPPERTOFNES<span>.</span>
        </div>

        <div class="welcome-content">

            <div class="tagline">
                RUANG LAPORAN KELAS
            </div>

            <h1>
                Suaramu,<br>
                Perubahan untuk Kelas.
            </h1>

            <p>
                Sampaikan laporan, keluhan, dan masukan dengan mudah
                melalui ruang komunikasi antara siswa dan wali kelas.
            </p>

        </div>

        <div class="left-footer">
            © 2026 LAPPERTOFNES · Sistem Laporan Kelas
        </div>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="right-panel">

        <div class="form-heading">

            <h2>Aktivasi Perangkat</h2>

            <p>
                Selamat datang! Aktifkan perangkatmu untuk mulai
                menggunakan LAPPERTOFNES.
            </p>

        </div>

        <!-- PILIH JENIS PROSES -->
        <div class="process-options">

            <label class="process-option">
                <input
                    type="radio"
                    name="jenis_proses"
                    value="baru"
                    form="activation-form"
                    @checked(old('jenis_proses', 'baru') === 'baru')
                >

                <strong>Aktivasi Akun Baru</strong>

                <small>
                    Untuk siswa yang belum pernah menggunakan LAPPERTOFNES.
                </small>
            </label>

            <label class="process-option">
                <input
                    type="radio"
                    name="jenis_proses"
                    value="pulihkan"
                    form="activation-form"
                    @checked(old('jenis_proses') === 'pulihkan')
                >

                <strong>Pulihkan Akun</strong>

                <small>
                    Untuk siswa yang berganti perangkat dan ingin mengembalikan riwayatnya.
                </small>
            </label>

        </div>

        @if (session('success'))
            <div class="success-box">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/aktivasi') }}" method="POST" id="activation-form">

            @csrf

            <!-- AKTIVASI BARU -->
            <div id="activation-fields">

                <span class="field-title">
                    Pilih Mode Penggunaan
                </span>

                <div class="mode-options">

                    <label class="mode-option">

                        <input
                            type="radio"
                            name="mode_login"
                            value="identitas"
                            @checked(old('mode_login', 'identitas') === 'identitas')
                        >

                        <strong>Dengan Identitas</strong>

                        <small>
                            Nama kamu ditampilkan kepada wali kelas.
                        </small>

                    </label>

                    <label class="mode-option">

                        <input
                            type="radio"
                            name="mode_login"
                            value="anonim"
                            @checked(old('mode_login') === 'anonim')
                        >

                        <strong>Anonim</strong>

                        <small>
                            Identitas kamu dirahasiakan dari wali kelas.
                        </small>

                    </label>

                </div>

                <!-- NAMA LENGKAP -->
                <div class="form-group" id="nama-field">

                    <label for="nama_lengkap">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama_lengkap"
                        id="nama_lengkap"
                        value="{{ old('nama_lengkap') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="100"
                        autocomplete="name"
                    >

                </div>

                <!-- TOKEN AKTIVASI -->
                <div class="form-group">

                    <label for="token">
                        Token Aktivasi Perangkat
                    </label>

                    <input
                        type="password"
                        name="token"
                        id="token"
                        placeholder="Masukkan token dari wali kelas"
                        autocomplete="off"
                    >

                </div>

            </div>

            <!-- PEMULIHAN AKUN -->
            <div id="recovery-fields" style="display: none;">

                <div class="form-group">

                    <label for="kode_pemulihan">
                        Kode Pemulihan Akun
                    </label>

                    <input
                        type="password"
                        name="kode_pemulihan"
                        id="kode_pemulihan"
                        placeholder="Masukkan kode pemulihan milikmu"
                        autocomplete="off"
                        disabled
                    >

                </div>

                <p style="font-size: 11px; color: #849188; margin-bottom: 18px; line-height: 1.6;">
                    Masukkan kode pemulihan yang kamu simpan saat
                    aktivasi sebelumnya. Kode ini akan mengembalikan
                    akses akun beserta riwayat percakapanmu.
                </p>

            </div>

            <button type="submit" class="activate-btn">
                Aktifkan Perangkat →
            </button>

        </form>

        <div class="admin-link">
            Kamu wali kelas?
            <a href="{{ url('/admin') }}">Login di sini</a>
        </div>

    </div>

</div>

<script>
    const pilihanMode = document.querySelectorAll(
        'input[name="mode_login"]'
    );

    const pilihanProses = document.querySelectorAll(
        'input[name="jenis_proses"]'
    );

    const namaField = document.getElementById('nama-field');
    const namaInput = document.getElementById('nama_lengkap');

    const tokenInput = document.getElementById('token');
    const kodePemulihan = document.getElementById('kode_pemulihan');

    const activationFields = document.getElementById('activation-fields');
    const recoveryFields = document.getElementById('recovery-fields');

    const tombolSubmit = document.querySelector('.activate-btn');

    function aturMode() {
        const pilihan = document.querySelector(
            'input[name="mode_login"]:checked'
        );

        const anonim = pilihan && pilihan.value === 'anonim';

        namaField.style.display = anonim ? 'none' : 'block';
        namaInput.required = !anonim;
    }

    function aturProses() {
        const pilihan = document.querySelector(
            'input[name="jenis_proses"]:checked'
        );

        const pemulihan = pilihan && pilihan.value === 'pulihkan';

        activationFields.style.display = pemulihan ? 'none' : 'block';
        recoveryFields.style.display = pemulihan ? 'block' : 'none';

        namaInput.disabled = pemulihan;
        tokenInput.disabled = pemulihan;
        tokenInput.required = !pemulihan;

        kodePemulihan.disabled = !pemulihan;
        kodePemulihan.required = pemulihan;

        tombolSubmit.textContent = pemulihan
            ? 'Pulihkan Akun →'
            : 'Aktifkan Perangkat →';

        if (!pemulihan) {
            aturMode();
        }
    }

    pilihanMode.forEach(function (radio) {
        radio.addEventListener('change', aturMode);
    });

    pilihanProses.forEach(function (radio) {
        radio.addEventListener('change', aturProses);
    });

    aturProses();
</script>

</body>
</html>
