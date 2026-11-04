<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Calon Presiden</title>
</head>
<body>

    <h2>Data Calon Presiden</h2>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>

    <hr>

    @foreach ($calon as $item)
        <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px;">

            <h3>Calon Nomor {{ $item->no_urut }}</h3>

            @if ($item->foto)
                <img src="{{ asset($item->foto) }}"
                     alt="Foto calon"
                     width="120">
            @endif

            <p><strong>Nama:</strong> {{ $item->nama_calon }}</p>

            <p><strong>Visi:</strong></p>
            <p>{{ $item->visi }}</p>

            <p><strong>Misi:</strong></p>
            <p>{!! nl2br(e($item->misi)) !!}</p>

        </div>
    @endforeach

</body>
</html>