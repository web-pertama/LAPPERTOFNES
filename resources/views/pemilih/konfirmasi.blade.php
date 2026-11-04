
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pilihan</title>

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
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 750px;
            background: #d9e3ec;
            padding: 20px;
            text-align: center;
        }

        .judul {
            color: #655b68;
            margin-bottom: 12px;
            font-size: 15px;
        }

        .isi {
            background: white;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            text-align: left;
        }

        .foto {
            width: 210px;
            flex-shrink: 0;
            text-align: center;
        }

        .foto img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 15px;
        }

        .foto h3 {
            margin-top: 10px;
            font-size: 16px;
        }

        .foto p {
            color: #655b68;
            margin-top: 5px;
        }

        .detail {
            color: #655b68;
            font-size: 13px;
            line-height: 1.6;
        }

        .peringatan {
            color: #655b68;
            font-weight: bold;
            margin: 15px 0;
            font-size: 14px;
        }

        .tombol {
            display: flex;
            gap: 12px;
        }

        button {
            width: 50%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .simpan {
            background: black;
            color: white;
        }

        .batal {
            background: #eeeeee;
            color: #655b68;
        }

        button:hover {
            opacity: 0.8;
        }

        @media (max-width: 550px) {
            .isi {
                flex-direction: column;
            }

            .foto {
                width: 100%;
            }

            .tombol {
                flex-direction: column;
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h3 class="judul">Anda telah memilih calon berikut:</h3>

    <div class="isi">

        <div class="foto">

            @if ($calon->foto)
                <img src="{{ asset($calon->foto) }}" alt="Foto calon">
            @else
                <div style="padding: 60px 0; background: #eee;">
                    Foto belum tersedia
                </div>
            @endif

            <h3>
                Calon Presiden {{ str_pad($calon->no_urut, 2, '0', STR_PAD_LEFT) }}
            </h3>

            <p>{{ $calon->nama_calon }}</p>

        </div>

        <div class="detail">

            <p><strong>Visi:</strong></p>
            <p>{{ $calon->visi }}</p>

            <p><strong>Misi:</strong></p>
            <p>{!! nl2br(e($calon->misi)) !!}</p>

        </div>

    </div>

    <p class="peringatan">
        Jika anda menekan Simpan, suara akan dikirim
        dan pilihan tidak dapat diubah.
    </p>

    <div class="tombol">

        <form action="{{ route('pemilih.simpan') }}" method="POST" style="width: 50%;">
            @csrf


            <button type="submit" class="simpan" style="width: 100%;">
                Simpan
            </button>
        </form>

        <form action="{{ route('pemilih.calon') }}" method="GET" style="width: 50%;">
            <button type="submit" class="batal" style="width: 100%;">
                Batal
            </button>
        </form>

    </div>

</div>

</body>
</html>
