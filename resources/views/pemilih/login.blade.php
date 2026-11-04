<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pemilih - E-Voting</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #d9e3ec;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 350px;
            background: white;
            padding: 25px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .judul {
            color: #655b68;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .slogan {
            color: #6686b4;
            font-size: 13px;
            margin-bottom: 20px;
        }

        hr {
            border: none;
            border-top: 1px solid #eeeeee;
            margin-bottom: 22px;
        }

        .form-login {
            text-align: left;
        }

        label {
            display: block;
            font-size: 18px;
            font-weight: bold;
            color: #655b68;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 13px 18px;
            border: none;
            outline: none;
            border-radius: 30px;
            background: #eeeeee;
            font-size: 13px;
            margin-bottom: 65px;
        }

        input:focus {
            box-shadow: 0 0 0 2px #9a83b8;
        }

        button {
            width: 75%;
            display: block;
            margin: 0 auto 12px;
            padding: 10px;
            border: none;
            border-radius: 30px;
            background: black;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #444444;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-bottom: 12px;
            text-align: center;
        }

        footer {
            color: #6686b4;
            font-size: 10px;
            margin-top: 10px;
        }

        @media (max-width: 400px) {
            .login-container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <h2 class="judul">E-Voting Presiden</h2>
        <p class="slogan">Tetap, Tepat, Akurat</p>

        <hr>

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        @if ($errors->any())
            <p class="error">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('pemilih.login.proses') }}"
              method="POST" class="form-login">

            @csrf

            <label for="pin">PIN Pemilih</label>

            <input
                type="text"
                id="pin"
                name="pin"
                maxlength="6"
                pattern="[0-9]{6}"
                inputmode="numeric"
                placeholder="Masukkan 6 digit PIN"
                required
            >

            <button type="submit">
                Masuk →
            </button>

        </form>

        <footer>
            2026 E-Voting Presiden | SMKN 1 Sumedang
        </footer>

    </div>

</body>
</html>