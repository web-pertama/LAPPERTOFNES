
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Aspirasi - SUARA SEKOLAH</title>
</head>
<body>

    <h1>Daftar Aspirasi Masuk</h1>

    <p>Berikut seluruh aspirasi yang telah dikirim.</p>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No.</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Jenis Pengirim</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($aspirasi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>{{ ucfirst($item->jenis_pengirim) }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ $item->tanggal_kirim }}</td>
                    <td>
                        <a href="{{ url('/admin/aspirasi/'.$item->id_aspirasi) }}">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada aspirasi yang masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="{{ url('/admin/dashboard') }}">Kembali ke Dashboard</a>

</body>
</html>
