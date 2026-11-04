
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemilihan Presiden</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f2f6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 750px;
            background: #d9e3ec;
            padding: 25px;
        }

        .header {
            background: white;
            text-align: center;
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 20px;
        }

        .header h2 {
            color: #655b68;
            margin-bottom: 10px;
        }

        .header p {
            color: #6686b4;
        }

        .daftar-calon {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .card {
            background: white;
            width: 50%;
            border-radius: 18px;
            overflow: hidden;
            text-align: center;
            padding-bottom: 15px;
        }

        .card img {
            width: 100%;
            height: 130px;
            object-fit: cover;
        }

        .nomor {
            color: #6686b4;
            font-weight: bold;
            margin-top: 5px;
        }

        .nama {
            color: #50545d;
            margin: 5px 0 20px;
        }

        button {
            width: 90%;
            padding: 8px;
            border: none;
            border-radius: 25px;
            background: #eeeeee;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #d9e3ec;
        }

        @media (max-width: 550px) {
            .daftar-calon {
                flex-direction: column;
            }

            .card {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Pemilihan Presiden</h2>
        <p>Silahkan pilih satu calon presiden pilihan anda!!</p>
    </div>

    <div class="daftar-calon">

        @foreach ($calon as $item)

        <div class="card">
            @if ($item->foto)
                <img src="{{ asset($item->foto) }}"
                     alt="Foto {{ $item->nama_calon }}">
            @else
                <div style="padding: 50px 0; background: #eee;">
                    Foto belum tersedia
                </div>
            @endif

            <p class="nomor">
                {{ str_pad($item->no_urut, 2, '0', STR_PAD_LEFT) }}
            </p>

            <h3 class="nama">
                {{ $item->nama_calon }}
            </h3>

            <form action="{{ route('pemilih.konfirmasi') }}" method="POST">
                @csrf

                <input type="hidden" name="no_urut"
                       value="{{ $item->no_urut }}">

                <button type="submit">Pilih</button>
            </form>

        </div>

        @endforeach

    </div>

</div>

</body>
</html>
