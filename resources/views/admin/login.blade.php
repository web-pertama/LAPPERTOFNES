
```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin E-Voting</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f2f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-box {
            background: white;
            padding: 35px;
            width: 320px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            text-align: center;
            color: #263b50;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #263b50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1b2b3b;
        }

        .error {
            color: red;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Login Admin</h2>

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf

            <input type="text" name="username"
                   placeholder="Masukkan Username" required>

            <input type="password" name="password"
                   placeholder="Masukkan Password" required>

            <button type="submit">Masuk</button>
        </form>
    </div>

</body>
</html>
```
