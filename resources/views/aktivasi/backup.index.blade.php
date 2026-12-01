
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

        /* BAGIAN KIRI */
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

        /* BAGIAN KANAN */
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

        /* PILIHAN MODE */
        .mode-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 22px;
        }

        .mode-option {
            position: relative;
            border: 1px solid #e2ebe4;
            border-radius: 12px;
            padding: 15px 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .mode-option:has(input:checked) {
            background: #edf7f0;
            border-color: #278653;
        }

        .mode-option input {
            accent-color: #218653;
            margin-right: 5px;
        }

        .mode-option strong {
            display: block;
            font-size: 12px;
            margin: 9px 0 5px;
        }

        .mode-option small {
            color: #849188;
            font-size: 10px;
            line-height: 1.5;
            display: block;
        }

        /* FORM */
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
            .mode-options {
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


        <form action="{{ url('/aktivasi') }}" method="POST">

            @csrf

            <!-- PILIH MODE -->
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


            <!-- TOKEN -->
            <div class="form-group">

                <label for="token">
                    Token Kelas
                </label>

                <input
                    type="password"
                    name="token"
                    id="token"
                    placeholder="Masukkan token kelas"
                    required
                    autocomplete="off"
                >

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

    const namaField = document.getElementById('nama-field');
    const namaInput = document.getElementById('nama_lengkap');

    function aturMode() {

        const pilihan = document.querySelector(
            'input[name="mode_login"]:checked'
        );

        if (pilihan && pilihan.value === 'anonim') {

            namaField.style.display = 'none';
            namaInput.required = false;

        } else {

            namaField.style.display = 'block';
            namaInput.required = true;

        }
    }

    pilihanMode.forEach(function (radio) {
        radio.addEventListener('change', aturMode);
    });

    aturMode();
</script>

</body>
</html>
