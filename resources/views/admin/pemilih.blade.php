<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pemilih</title>
</head>
<body>

    <h2>Data Pemilih</h2>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    <hr>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Pemilih</th>
            <th>Kelas</th>
        </tr>

        @foreach ($pemilih as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_pemilih }}</td>
            <td>{{ $item->kelas }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>