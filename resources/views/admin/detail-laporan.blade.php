
<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan | LAPPERTOFNES</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f6f2;
            color: #263b30;
        }

        button, textarea, select {
            font-family: inherit;
        }

        .container {
            max-width: 1150px;
            margin: 0 auto;
            padding: 30px 22px 50px;
        }

        /* HEADER */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: white;
            background: linear-gradient(135deg, #176b40, #35a46b);
            font-size: 21px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            color: #176b40;
            letter-spacing: -.5px;
        }

        .brand-subtitle {
            color: #8a998f;
            font-size: 10px;
        }

        .back-btn {
            text-decoration: none;
            color: #218653;
            background: white;
            border: 1px solid #dce9df;
            border-radius: 10px;
            padding: 11px 15px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .back-btn:hover {
            background: #e6f4e9;
        }

        /* PAGE HEADING */
        .page-heading {
            background: linear-gradient(120deg, #174b35, #218653, #42a875);
            border-radius: 19px;
            padding: 27px 30px;
            color: white;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 9px 25px rgba(23,107,64,.12);
        }

        .page-heading::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            right: -60px;
            top: -115px;
        }

        .heading-content {
            position: relative;
            z-index: 1;
        }

        .heading-label {
            display: inline-block;
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            padding: 6px 11px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            margin-bottom: 12px;
        }

        .page-heading h1 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: rgba(255,255,255,.82);
            font-size: 11px;
            line-height: 1.7;
        }

        /* CARD */
        .card {
            background: white;
            border: 1px solid #e5eee7;
            border-radius: 17px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 5px 18px rgba(35,75,48,.035);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .card-heading-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #e7f4eb;
            font-size: 19px;
            flex-shrink: 0;
        }

        .card-heading h2 {
            color: #263b30;
            font-size: 15px;
        }

        .card-heading p {
            color: #91a096;
            font-size: 10px;
            margin-top: 3px;
        }

        /* INFORMASI */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .info-item {
            background: #f5f9f6;
            border: 1px solid #edf2ee;
            border-radius: 12px;
            padding: 15px;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .info-item small {
            display: block;
            color: #91a096;
            font-size: 10px;
            margin-bottom: 7px;
        }

        .info-item strong {
            color: #344c3c;
            font-size: 12px;
            font-weight: 700;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .priority {
            background: #fff2df;
            color: #bd781b;
        }

        .archived {
            background: #fff3d6;
            color: #946200;
        }

        .status-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 17px;
        }

        .archive-info {
            background: #fff9eb;
            color: #8a681c;
            border: 1px solid #f1e2b9;
            border-radius: 11px;
            padding: 14px;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 17px;
        }

        /* BUTTON */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            background: #218653;
            color: white;
            padding: 12px 17px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
            margin-top: 13px;
        }

        .btn:hover {
            background: #176b40;
            transform: translateY(-1px);
        }

        .btn-archive {
            background: #eaf4ed;
            color: #176b40;
            border: 1px solid #cfe4d4;
        }

        .btn-archive:hover {
            background: #dceee1;
        }

        .btn-restore {
            background: #fff3d6;
            color: #946200;
            border: 1px solid #f0dfb2;
        }

        .btn-restore:hover {
            background: #f9e9bd;
        }

        /* CHAT */
        .chat-card {
            padding: 0;
            overflow: hidden;
        }

        .chat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 19px 23px;
            border-bottom: 1px solid #eaf0eb;
            background: #fff;
        }

        .chat-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-header-icon {
            width: 41px;
            height: 41px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #e6f4e9;
            font-size: 19px;
        }

        .chat-header h2 {
            font-size: 14px;
            color: #263b30;
        }

        .chat-header p {
            color: #91a096;
            font-size: 10px;
            margin-top: 3px;
        }

        .chat-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #218653;
            background: #e9f6ed;
            border-radius: 20px;
            padding: 7px 11px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #36a66b;
            border-radius: 50%;
        }

        .chat-area {
            background-color: #f1f6f2;
            background-image: radial-gradient(#dce9df 0.7px, transparent 0.7px);
            background-size: 18px 18px;
            padding: 25px;
            min-height: 250px;
        }

        .date-divider {
            text-align: center;
            margin-bottom: 22px;
        }

        .date-divider span {
            display: inline-block;
            color: #7f9184;
            background: white;
            border: 1px solid #e4ece6;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 600;
        }

        .message {
            width: fit-content;
            max-width: 76%;
            padding: 13px 16px;
            border-radius: 14px;
            margin-bottom: 15px;
            font-size: 12px;
            line-height: 1.8;
            overflow-wrap: anywhere;
            box-shadow: 0 3px 9px rgba(35,75,48,.04);
        }

        .student {
            background: white;
            border: 1px solid #e4ebe5;
            border-top-left-radius: 4px;
            margin-right: auto;
        }

        .admin {
            background: #dff3e4;
            border: 1px solid #d1ebd8;
            border-top-right-radius: 4px;
            margin-left: auto;
        }

        .sender {
            display: block;
            font-size: 10px;
            font-weight: 800;
            color: #218653;
            margin-bottom: 6px;
        }

        .admin .sender {
            color: #176b40;
        }

        .message p {
            color: #405548;
            white-space: pre-wrap;
        }

        .time {
            display: block;
            text-align: right;
            font-size: 9px;
            color: #91a096;
            margin-top: 8px;
        }

        .attachment {
            display: block;
            max-width: 100%;
            max-height: 330px;
            object-fit: contain;
            border-radius: 10px;
            margin-top: 10px;
            background: #e7eee9;
        }

        video.attachment {
            width: 100%;
            max-width: 350px;
        }

        .empty-chat {
            text-align: center;
            padding: 55px 15px;
            color: #91a096;
            font-size: 11px;
        }

        .empty-chat-icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        /* FORM */
        .form-card textarea,
        .form-card select {
            width: 100%;
            border: 1px solid #dce7df;
            border-radius: 11px;
            padding: 13px 15px;
            font-size: 12px;
            outline: none;
            background: #fbfdfb;
            color: #344c3c;
            transition: .2s;
        }

        .form-card textarea:focus,
        .form-card select:focus {
            border-color: #218653;
            background: white;
            box-shadow: 0 0 0 3px rgba(33,134,83,.08);
        }

        .form-card textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.7;
        }

        .form-label {
            display: block;
            color: #52675a;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-help {
            color: #91a096;
            font-size: 10px;
            margin-top: 7px;
        }

        .success {
            background: #e5f7e9;
            color: #18743e;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 11px;
            margin-bottom: 15px;
        }

        .error {
            background: #fff0f0;
            color: #c83d3d;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 11px;
            margin-bottom: 15px;
        }

        .error p + p {
            margin-top: 5px;
        }

        .readonly-notice {
            background: #f5f8f5;
            border: 1px solid #e5eee7;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            color: #829188;
            font-size: 11px;
            line-height: 1.8;
        }

        @media(max-width: 650px) {
            .container {
                padding: 20px 13px 35px;
            }

            .topbar {
                align-items: flex-start;
            }

            .brand-name {
                font-size: 16px;
            }

            .back-btn {
                font-size: 10px;
                padding: 9px 11px;
            }

            .page-heading {
                padding: 23px 20px;
            }

            .page-heading h1 {
                font-size: 20px;
            }

            .card {
                padding: 19px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .chat-card {
                padding: 0;
            }

            .chat-header {
                padding: 16px;
            }

            .chat-area {
                padding: 17px 12px;
            }

            .message {
                max-width: 90%;
                padding: 11px 13px;
            }

            .chat-status {
                font-size: 9px;
                padding: 6px 8px;
            }
        }

        @media(max-width: 390px) {
            .chat-status {
                display: none;
            }
        }
    </style>
</head>

<body>

@php
    $diarsipkan = !is_null($laporan->diarsipkan_pada);
    $pesanAktif = $laporan->pesan->whereNull('dihapus_pada');
@endphp

<div class="container">

    <!-- HEADER -->
    <div class="topbar">

        <div class="brand">
            <div class="brand-icon">L</div>

            <div>
                <div class="brand-name">LAPPERTOFNES.</div>
                <div class="brand-subtitle">Sistem Laporan Siswa</div>
            </div>
        </div>

        <a href="{{ $diarsipkan ? route('admin.arsip') : url('/admin/laporan') }}"
           class="back-btn">
            ← {{ $diarsipkan ? 'Kembali ke Arsip' : 'Daftar Laporan' }}
        </a>

    </div>

    <!-- HERO -->
    <div class="page-heading">

        <div class="heading-content">

            <span class="heading-label">
                ✦ RUANG PENGELOLAAN LAPORAN
            </span>

            <h1>Detail Percakapan</h1>

            <p>
                Baca laporan siswa dan berikan tanggapan secara langsung
                melalui ruang percakapan ini.
            </p>

        </div>

    </div>

    <!-- INFORMASI LAPORAN -->
    <div class="card">

        <div class="card-heading">

            <div class="card-heading-icon">📋</div>

            <div>
                <h2>Informasi Laporan</h2>
                <p>Ringkasan laporan yang dikirim oleh siswa.</p>
            </div>

        </div>

        <div class="info-grid">

            <div class="info-item">
                <small>Judul Laporan</small>
                <strong>{{ $laporan->judul }}</strong>
            </div>

            <div class="info-item">
                <small>Kategori Laporan</small>

                <span class="badge"
                    style="{{ $laporan->kategori->warna ? 'background:' . $laporan->kategori->warna . '20;color:' . $laporan->kategori->warna : 'background:#e6f5eb;color:#18743e' }}">
                    {{ $laporan->kategori->nama_kategori }}
                </span>
            </div>

            <div class="info-item">
                <small>Nama Pelapor</small>

                <strong>
                    {{ $laporan->pengguna->nama_lengkap
                        ?? 'Pelapor-' . str_pad($laporan->id_pengguna, 3, '0', STR_PAD_LEFT) }}
                </strong>
            </div>

            <div class="info-item">
                <small>Tanggal Laporan</small>
                <strong>{{ $laporan->created_at->format('d M Y, H:i') }}</strong>
            </div>

        </div>

        <div class="status-row">

            @if ($laporan->prioritas_khusus)
                <span class="badge priority">★ Prioritas Khusus</span>
            @endif

            @if ($diarsipkan)
                <span class="badge archived">📦 Percakapan Diarsipkan</span>
            @endif

        </div>

        @if ($diarsipkan)

            <div class="archive-info">
                Percakapan ini diarsipkan pada
                <strong>{{ $laporan->diarsipkan_pada->format('d M Y, H:i') }}</strong>.
                Seluruh riwayat pesan dan lampiran tetap tersimpan.
            </div>

            <form
                action="{{ route('admin.laporan.buka-arsip', $laporan->id_laporan) }}"
                method="POST"
                onsubmit="return confirm('Kembalikan percakapan ini ke daftar laporan aktif?')"
            >
                @csrf

                <button type="submit" class="btn btn-restore">
                    ↩ Buka Kembali Percakapan
                </button>
            </form>

        @else

            <form
                action="{{ route('admin.laporan.arsipkan', $laporan->id_laporan) }}"
                method="POST"
                onsubmit="return confirm('Arsipkan percakapan ini? Riwayat pesan dan lampiran tetap tersimpan.')"
            >
                @csrf

                <button type="submit" class="btn btn-archive">
                    📦 Arsipkan Percakapan
                </button>
            </form>

        @endif

    </div>

    <!-- RUANG CHAT -->
    <div class="card chat-card">

        <div class="chat-header">

            <div class="chat-header-left">

                <div class="chat-header-icon">💬</div>

                <div>
                    <h2>Ruang Percakapan</h2>
                    <p>Komunikasi siswa dan wali kelas</p>
                </div>

            </div>

            <span class="chat-status">
                <span class="status-dot"></span>
                Riwayat Pesan
            </span>

        </div>

        <div class="chat-area">

            @forelse ($pesanAktif as $pesan)

                <div class="message {{ $pesan->pengirim === 'admin' ? 'admin' : 'student' }}">

                    <span class="sender">
                        {{ $pesan->pengirim === 'admin' ? 'Wali Kelas' : 'Siswa' }}
                    </span>

                    @if ($pesan->isi_pesan)
                        <p>{{ $pesan->isi_pesan }}</p>
                    @endif

                    @foreach ($pesan->lampiran as $file)

                        @if ($file->jenis_file === 'foto')

                            <img
                                src="{{ asset('storage/' . $file->path_file) }}"
                                alt="Lampiran foto"
                                class="attachment"
                                loading="lazy"
                            >

                        @elseif ($file->jenis_file === 'video')

                            <video controls class="attachment">
                                <source src="{{ asset('storage/' . $file->path_file) }}">
                                Browser tidak mendukung video.
                            </video>

                        @endif

                    @endforeach

                    <span class="time">
                        {{ $pesan->terkirim_pada }}
                    </span>

                </div>

            @empty

                <div class="empty-chat">
                    <div class="empty-chat-icon">💬</div>
                    Belum ada percakapan. Pesan dari siswa akan muncul di sini.
                </div>

            @endforelse

        </div>

    </div>

    @if (!$diarsipkan)

        <!-- BALAS PESAN -->
        <div class="card form-card">

            <div class="card-heading">

                <div class="card-heading-icon">✉️</div>

                <div>
                    <h2>Balas Pesan Siswa</h2>
                    <p>Kirim tanggapan atau informasi kepada siswa.</p>
                </div>

            </div>

            @if (session('success'))
                <div class="success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ url('/admin/laporan/' . $laporan->id_laporan . '/pesan') }}"
                method="POST"
            >
                @csrf

                <label class="form-label">Isi Balasan</label>

                <textarea
                    name="isi_pesan"
                    placeholder="Tuliskan balasan untuk siswa dengan bahasa yang baik..."
                    required
                >{{ old('isi_pesan') }}</textarea>

                <p class="form-help">
                    Pastikan balasan mudah dipahami dan sesuai dengan laporan siswa.
                </p>

                <button type="submit" class="btn">
                    ✉ Kirim Balasan
                </button>

            </form>

        </div>

        <!-- PRIORITAS -->
        <div class="card form-card">

            <div class="card-heading">

                <div class="card-heading-icon"
                     style="background:#fff2df;">
                    ⭐
                </div>

                <div>
                    <h2>Pengaturan Prioritas</h2>
                    <p>Tentukan apakah laporan perlu mendapatkan perhatian khusus.</p>
                </div>

            </div>

            <form
                action="{{ url('/admin/laporan/' . $laporan->id_laporan . '/prioritas') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <label class="form-label">Status Prioritas</label>

                <select name="prioritas_khusus">

                    <option value="0" {{ !$laporan->prioritas_khusus ? 'selected' : '' }}>
                        Tidak, Prioritas Normal
                    </option>

                    <option value="1" {{ $laporan->prioritas_khusus ? 'selected' : '' }}>
                        Ya, Prioritas Khusus
                    </option>

                </select>

                <button type="submit" class="btn">
                    ✓ Simpan Perubahan
                </button>

            </form>

        </div>

    @else

        <div class="readonly-notice">
            🔒 <strong>Percakapan dalam mode arsip.</strong><br>
            Buka kembali percakapan untuk mengirim balasan atau mengubah prioritas.
        </div>

    @endif

</div>

<script>
    function kirimHeartbeat() {
        fetch("{{ url('/admin/heartbeat') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                "Accept": "application/json"
            },
            credentials: "same-origin"
        });
    }

    kirimHeartbeat();

    setInterval(kirimHeartbeat, 5000);
</script>

</body>
</html>
