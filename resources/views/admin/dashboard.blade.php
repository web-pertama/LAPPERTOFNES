
```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin E-Voting</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f4f9;
            color: #263b50;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #263b50;
            color: white;
            padding: 25px 20px;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar h2 {
            margin-bottom: 5px;
        }

        .sidebar p {
            color: #bdc9d6;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #3d5875;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
        }

        .header p {
            color: #718096;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .card p {
            color: #718096;
            margin-bottom: 10px;
        }

        .card h2 {
            font-size: 32px;
            margin: 0;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #d9534f;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>E-VOTING</h2>
        <p>ADMIN PANEL</p>

        <a href="{{ route('admin.dashboard') }}" class="active">
            Dashboard
        </a>

       <a href="{{ route('admin.pemilih') }}">Data Pemilih</a>
       
<a href="{{ route('admin.calon') }}">Data Calon</a>

        <a href="{{ route('admin.hasil') }}">
            Hasil Voting
        </a>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="main">

        <div class="header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di sistem E-Voting Presiden.</p>
            </div>
        </div>

        <div class="cards">

            <div class="card">
                <p>Total Pemilih</p>
                <h2>{{ $jumlahPemilih }}</h2>
            </div>

            <div class="card">
                <p>Total Calon</p>
                <h2>{{ $jumlahCalon }}</h2>
            </div>

            <div class="card">
                <p>Total Suara Masuk</p>
                <h2>{{ $jumlahSuara }}</h2>
            </div>

        </div>

        <div class="content">
            <h2>Informasi Sistem</h2>
            <p>Dashboard ini digunakan untuk memantau data pemilih,
               calon presiden, dan jumlah suara yang masuk.</p>
        </div>

    </div>

</body>
</html>
```
