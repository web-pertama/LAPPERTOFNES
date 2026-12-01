
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi - SUARA SEKOLAH</title>
</head>
<body>

    <h1>Detail Aspirasi</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h2>{{ $aspirasi->judul }}</h2>

    <p><strong>Kategori:</strong> {{ $aspirasi->kategori->nama_kategori }}</p>
    <p><strong>Nama Pengirim:</strong> {{ $aspirasi->nama_pengirim ?: 'Anonim' }}</p>
    <p><strong>Jenis Pengirim:</strong> {{ ucfirst($aspirasi->jenis_pengirim) }}</p>
    <p><strong>Tanggal:</strong> {{ $aspirasi->tanggal_kirim }}</p>

    <h3>Isi Aspirasi</h3>
    <p>{{ $aspirasi->isi_aspirasi }}</p>

    <hr>

    <h3>Ubah Status Aspirasi</h3>

    <form action="{{ url('/admin/aspirasi/'.$aspirasi->id_aspirasi.'/status') }}" method="POST">
        @csrf
        @method('PUT')

        <select name="status" required>
            <option value="menunggu" {{ $aspirasi->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="diproses" {{ $aspirasi->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai" {{ $aspirasi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="ditolak" {{ $aspirasi->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>

        <button type="submit">Simpan Status</button>
    </form>

    <hr>

    <h3>Berikan Tanggapan</h3>

    <form action="{{ url('/admin/aspirasi/'.$aspirasi->id_aspirasi.'/tanggapan') }}" method="POST">
        @csrf

        <textarea name="isi_tanggapan" rows="5" cols="50"
            placeholder="Tuliskan tanggapan admin..." required></textarea>

        <br><br>

        <button type="submit">Kirim Tanggapan</button>
    </form>

    <hr>

    <h3>Riwayat Tanggapan</h3>

    @forelse ($aspirasi->tanggapan as $item)
        <div>
            <p>{{ $item->isi_tanggapan }}</p>
            <small>Admin: {{ $item->username }}</small>
            <br>
            <small>
                {{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}
            </small>
        </div>
        <hr>
    @empty
        <p>Belum ada tanggapan.</p>
    @endforelse

    <br>

    <a href="{{ url('/admin/aspirasi') }}">Kembali ke Daftar Aspirasi</a>

</body>
</html>
