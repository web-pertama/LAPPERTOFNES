
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Wali Kelas | LAPPERTOFNES</title>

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
            background: #edf4ef;
            color: #263b30;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(27, 76, 47, .12);
        }

        /* PANEL KIRI */
        .left-panel {
            position: relative;
            overflow: hidden;
            padding: 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background:
                radial-gradient(circle at 85% 15%, rgba(116, 207, 148, .22), transparent 32%),
                linear-gradient(145deg, #123e2b, #176b40 55%, #218653);
        }

        .decoration {
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .decoration.one {
            width: 340px;
            height: 340px;
            right: -145px;
            bottom: 60px;
        }

        .decoration.two {
            width: 240px;
            height: 240px;
            right: -95px;
            bottom: 110px;
        }

        .decoration.three {
            width: 130px;
            height: 130px;
            right: -40px;
            bottom: 165px;
            background: rgba(255,255,255,.035);
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .brand span {
            color: #9ee5b5;
        }

        .brand-caption {
            color: #c2e4cd;
            font-size: 9px;
            letter-spacing: 2px;
            margin-top: 7px;
            font-weight: 600;
        }

        .welcome {
            margin-top: 115px;
            max-width: 390px;
        }

        .welcome-tag {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 20px;
            background: rgba(255,255,255,.12);
            color: #b8e9c8;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 22px;
        }

        .welcome h1 {
            font-size: 35px;
            line-height: 1.3;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .welcome h1 span {
            color: #a9e5bc;
        }

        .welcome p {
            color: #d4ebdc;
            font-size: 12px;
            line-height: 2;
            max-width: 340px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
            margin-top: 32px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #e0f1e5;
            font-size: 10px;
        }

        .feature-icon {
            width: 27px;
            height: 27px;
            border-radius: 8px;
            background: rgba(255,255,255,.13);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .left-footer {
            position: relative;
            z-index: 1;
            color: #c1dfca;
            font-size: 9px;
            letter-spacing: .3px;
        }

        /* PANEL KANAN */
        .right-panel {
            padding: 55px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-icon {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            background: #e8f5ec;
            color: #218653;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 25px;
        }

        .heading {
            margin-bottom: 31px;
        }

        .heading .small-title {
            color: #218653;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 10px;
        }

        .heading h2 {
            color: #20382b;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .heading p {
            color: #89968e;
            font-size: 11px;
            line-height: 1.8;
        }

        .error-box {
            background: #fff0f0;
            color: #bd4545;
            border: 1px solid #f5dada;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #405548;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #e2eae4;
            border-radius: 10px;
            background: #fbfdfb;
            outline: none;
            font-family: inherit;
            font-size: 11px;
            color: #263b30;
            transition: .2s;
        }

        .input-wrapper input::placeholder {
            color: #aab5ad;
        }

        .input-wrapper input:focus {
            border-color: #278653;
            background: white;
            box-shadow: 0 0 0 4px rgba(39,134,83,.08);
        }

        .password-wrapper input {
            padding-right: 85px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #218653;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            margin-top: 7px;
            padding: 15px;
            border: none;
            border-radius: 10px;
            color: white;
            background: linear-gradient(110deg, #176b40, #278b57);
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 7px 17px rgba(33,134,83,.18);
            transition: .2s;
        }

        .login-btn:hover {
            background: linear-gradient(110deg, #125332, #176b40);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(33,134,83,.22);
        }

        .back-link {
            text-align: center;
            margin-top: 25px;
            color: #929e95;
            font-size: 10px;
        }

        .back-link a {
            color: #218653;
            font-weight: 800;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .right-footer {
            text-align: center;
            margin-top: 45px;
            padding-top: 18px;
            border-top: 1px solid #edf1ed;
            color: #a3ada5;
            font-size: 9px;
        }

        @media(max-width: 850px) {
            .login-container {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .left-panel {
                min-height: 390px;
                padding: 30px;
            }

            .welcome {
                margin-top: 55px;
            }

            .welcome h1 {
                font-size: 28px;
            }

            .feature-list {
                display: none;
            }

            .left-footer {
                margin-top: 30px;
            }

            .right-panel {
                padding: 38px 32px;
            }
        }

        @media(max-width: 480px) {
            body {
                padding: 14px;
            }

            .login-container {
                border-radius: 18px;
            }

            .left-panel {
                min-height: 310px;
                padding: 25px;
            }

            .welcome {
                margin-top: 45px;
            }

            .welcome h1 {
                font-size: 25px;
            }

            .welcome p {
                font-size: 11px;
            }

            .right-panel {
                padding: 32px 23px;
            }

            .heading h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- PANEL KIRI -->
    <div class="left-panel">

        <div class="decoration one"></div>
        <div class="decoration two"></div>
        <div class="decoration three"></div>

        <div class="left-content">

            <div class="brand">
                LAPPERTOFNES<span>.</span>
            </div>

            <div class="brand-caption">
                SISTEM LAPORAN KELAS
            </div>

            <div class="welcome">

                <div class="welcome-tag">
                    RUANG PENGELOLAAN LAPORAN
                </div>

                <h1>
                    Selamat Datang,<br>
                    <span>Wali Kelas!</span>
                </h1>

                <p>
                    Dengarkan setiap suara dan pahami setiap cerita.
                    Kelola laporan siswa untuk membangun lingkungan
                    kelas yang lebih nyaman, aman, dan terbuka.
                </p>

                <div class="feature-list">

                    <div class="feature-item">
                        <span class="feature-icon">✓</span>
                        Pengelolaan laporan siswa
                    </div>

                    <div class="feature-item">
                        <span class="feature-icon">▤</span>
                        Ruang percakapan yang terorganisir
                    </div>

                    <div class="feature-item">
                        <span class="feature-icon">⌑</span>
                        Riwayat laporan tersimpan
                    </div>

                </div>

            </div>

        </div>

        <div class="left-footer">
            © 2026 LAPPERTOFNES · Sistem Laporan Kelas
        </div>

    </div>

    <!-- PANEL KANAN -->
    <div class="right-panel">

        <div class="form-icon">
            ♙
        </div>

        <div class="heading">

            <div class="small-title">
                HALAMAN ADMINISTRATOR
            </div>

            <h2>Login Wali Kelas</h2>

            <p>
                Masuk menggunakan akun wali kelas untuk
                mengelola dan menanggapi laporan siswa.
            </p>

        </div>

        @if ($errors->any())
            <div class="error-box">
                ⚠ {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/admin/login') }}" method="POST">

            @csrf

            <!-- USERNAME -->
            <div class="form-group">

                <label for="username">
                    Username
                </label>

                <div class="input-wrapper">

                    <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                    >

                </div>

            </div>

            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="input-wrapper password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                    >
                        Lihat
                    </button>

                </div>

            </div>

            <button type="submit" class="login-btn">
                Masuk ke Dashboard →
            </button>

        </form>

        <div class="back-link">
            Kembali ke halaman siswa?
            <a href="{{ url('/aktivasi') }}">Klik di sini</a>
        </div>

        <div class="right-footer">
            © 2026 LAPPERTOFNES. All Rights Reserved.
        </div>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const tombol = document.querySelector('.toggle-password');

        if (password.type === 'password') {
            password.type = 'text';
            tombol.textContent = 'Sembunyikan';
        } else {
            password.type = 'password';
            tombol.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
