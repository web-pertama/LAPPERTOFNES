
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suara Berhasil Direkam</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f2f6;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 750px;
            background: #d9e3ec;
            padding: 25px;
            display: flex;
            justify-content: center;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 415px;
            padding: 45px 25px 20px;
            border-radius: 20px;
            text-align: center;
        }

        h1 {
            color: #655b68;
            font-size: 26px;
            margin-bottom: 18px;
        }

        .pesan {
            color: #6686b4;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 25px;
        }

        a {
            display: block;
            background: black;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 30px;
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 28px;
        }

        a:hover {
            background: #444;
        }

        footer {
            color: #6686b4;
            font-size: 11px;
        }

        @media (max-width: 450px) {
            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="card">

            <h1>Suara Anda Sudah Direkam!</h1>

            <p class="pesan">
                Terima kasih telah menggunakan hak pilih Anda.
                Suara Anda telah berhasil direkam dalam sistem
                E-Voting Presiden.
            </p>

            <a href="{{ route('pemilih.login') }}">
                Kembali ke Beranda
            </a>

            <footer>
                2026 E-Voting Presiden | SMKN 1 Sumedang
            </footer>

        </div>

    </div>

</body>
</html>
