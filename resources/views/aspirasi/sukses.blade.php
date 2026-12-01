
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Berhasil Dikirim</title>
</head>
<body>

    <h1>Aspirasi Berhasil Dikirim!</h1>

    <p>Terima kasih telah menyampaikan aspirasi untuk sekolah kita.</p>

    <h3>Simpan Kode Tracking Kamu</h3>

    <h2>{{ $kodeTracking }}</h2>

    <p>
        Gunakan kode tersebut untuk memantau perkembangan
        aspirasi kamu. Jangan bagikan kode ini kepada orang lain.
    </p>

    <a href="{{ url('/tracking') }}">Lacak Aspirasi</a>

    <br><br>

    <a href="{{ url('/') }}">Kembali ke Beranda</a>

</body>
</html>
