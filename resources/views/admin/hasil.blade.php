<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Voting</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        h2 {
            color: #222;
        }

        .card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }

        a {
            color: blue;
        }
    </style>
</head>
<body>

    <h2>Hasil Voting Presiden</h2>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    <hr>

    @foreach ($hasil as $item)
        <div class="card">
            <h3>Calon Nomor {{ $item->no_urut }}</h3>

            @if ($item->foto)
                <img src="{{ asset($item->foto) }}" alt="Foto calon">
            @endif

            <h3>{{ $item->nama_calon }}</h3>

            <p>Jumlah Suara: <strong>{{ $item->jumlah_suara }}</strong></p>
        </div>
    @endforeach

</body>
</html>