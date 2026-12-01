
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUARA SEKOLAH</title>
</head>
<body>

    <h1>SUARA SEKOLAH</h1>
<p>Sampaikan aspirasi, kritik, dan saran untuk sekolah kita.</p>

@if (session('success'))
    <div style="background: #d1fae5; padding: 20px; border-radius: 10px; margin: 20px 0;">
        <h2>{{ session('success') }}</h2>

        <p>Kode Tracking Aspirasi Kamu:</p>

        <h1>{{ session('kodeTracking') }}</h1>

        <p>Simpan kode ini untuk memantau perkembangan aspirasi kamu.</p>

        <a href="{{ url('/tracking') }}">Lacak Aspirasi</a>
    </div>
@endif

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/kirim-aspirasi') }}" method="POST">
        @csrf

        <label>Kategori Aspirasi</label><br>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id_kategori }}">
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Nama Pengirim (Opsional)</label><br>
        <input type="text" name="nama_pengirim"
            placeholder="Boleh dikosongkan">
        <br><br>

        <label>Jenis Pengirim</label><br>
        <select name="jenis_pengirim" required>
            <option value="">-- Pilih --</option>
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
            <option value="staf">Staf</option>
        </select>
        <br><br>

        <label>Judul Aspirasi</label><br>
        <input type="text" name="judul"
            placeholder="Masukkan judul aspirasi" required>
        <br><br>

        <label>Isi Aspirasi</label><br>
        <textarea name="isi_aspirasi" rows="6"
            placeholder="Tuliskan aspirasi kamu..." required></textarea>
        <br><br>

       <button type="submit">Kirim Aspirasi</button>
</form>

    <hr>

    <a href="{{ url('/tracking') }}">Lacak Aspirasi</a>
    <br>
    <a href="{{ url('/admin') }}">Login Admin</a>

</body>
</html>
