
@extends('layouts.siswa')

@section('title', 'Ruang Percakapan')
@section('page-title', 'Detail Laporan')

@section('content')

<style>

.conversation-page {
    color: #254B39;
}

/* HEADER LAPORAN */
.conversation-hero {
    position: relative;
    overflow: hidden;
    padding: 27px;
    margin-bottom: 20px;
    border-radius: 21px;
    color: white;
    background: linear-gradient(125deg, #245C46, #347A59 65%, #72A77D);
}

.conversation-hero::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    right: -55px;
    bottom: -105px;
    border-radius: 50%;
    background: rgba(255,255,255,.12);
}

.hero-top {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
}

.hero-label {
    display: block;
    margin-bottom: 9px;
    color: #DCEBDD;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.3px;
}

.hero-title {
    margin: 0 0 12px;
    font-size: 23px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.hero-category {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 30px;
    background: rgba(255,255,255,.17);
    color: white;
    font-size: 11px;
    font-weight: 650;
}

.hero-date {
    position: relative;
    z-index: 1;
    display: block;
    margin-top: 19px;
    color: #E2EEE5;
    font-size: 11px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 13px;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 10px;
    color: white;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    transition: .2s;
}

.back-link:hover {
    background: rgba(255,255,255,.15);
}

/* KARTU PERCAKAPAN */
.conversation-card {
    overflow: hidden;
    margin-bottom: 20px;
    border: 1px solid #DCEBDD;
    border-radius: 19px;
    background: #FFFFFF;
    box-shadow: 0 7px 22px rgba(36,92,70,.06);
}

.conversation-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 19px 22px;
    border-bottom: 1px solid #EAF2E9;
}

.heading-left {
    display: flex;
    align-items: center;
    gap: 11px;
}

.heading-icon {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 12px;
    background: #EAF3E9;
    color: #245C46;
    font-size: 18px;
}

.conversation-heading h3 {
    margin: 0 0 4px;
    font-size: 14px;
    color: #245C46;
}

.conversation-heading p {
    margin: 0;
    font-size: 10px;
    color: #829889;
}

.chat-status {
    padding: 7px 10px;
    border-radius: 20px;
    background: #EAF3E9;
    color: #347A59;
    font-size: 10px;
    font-weight: 700;
}

/* AREA CHAT */
.chat-window {
    display: flex;
    flex-direction: column;
    gap: 19px;
    min-height: 330px;
    max-height: 570px;
    overflow-y: auto;
    padding: 23px 20px;
    background-color: #F1F7F1;
    background-image: radial-gradient(#D8E8D9 0.7px, transparent 0.7px);
    background-size: 17px 17px;
    scroll-behavior: smooth;
}

.chat-date-divider {
    align-self: center;
    padding: 7px 13px;
    border-radius: 20px;
    background: #FFFFFF;
    color: #829889;
    font-size: 10px;
    box-shadow: 0 2px 7px rgba(36,92,70,.05);
}

.message-row {
    display: flex;
    width: 100%;
}

.message-row.student {
    justify-content: flex-end;
}

.message-row.admin {
    justify-content: flex-start;
}

.chat-bubble {
    position: relative;
    max-width: 76%;
    min-width: 100px;
    padding: 13px 15px 10px;
    border-radius: 15px;
    overflow-wrap: anywhere;
    box-shadow: 0 2px 6px rgba(36,92,70,.05);
}

/* PESAN SISWA */
.student .chat-bubble {
    border: 1px solid #C9E4CE;
    border-bottom-right-radius: 4px;
    background: #E1F1E3;
}

/* PESAN WALI KELAS */
.admin .chat-bubble {
    border: 1px solid #E2EDE2;
    border-bottom-left-radius: 4px;
    background: #FFFFFF;
}

.sender-name {
    display: block;
    margin-bottom: 7px;
    color: #347A59;
    font-size: 10px;
    font-weight: 800;
}

.admin .sender-name {
    color: #6A8B70;
}

.message-text {
    margin: 0;
    color: #304D3B;
    font-size: 12px;
    line-height: 1.8;
    white-space: pre-wrap;
}

/* LAMPIRAN FOTO DAN VIDEO */
.chat-attachment {
    display: block;
    max-width: 100%;
    max-height: 270px;
    margin-top: 10px;
    border-radius: 11px;
    object-fit: contain;
    background: #EAF3E9;
}

.message-time {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 5px;
    margin-top: 9px;
    color: #829889;
    font-size: 9px;
}

.message-tick {
    font-size: 13px;
    font-weight: 800;
    letter-spacing: -3px;
    padding-right: 3px;
}

.message-delete {
    display: inline-block;
    padding: 5px 0;
    margin-top: 5px;
    border: none;
    background: transparent;
    color: #C16C65;
    font-size: 10px;
    font-weight: 650;
    cursor: pointer;
}

.message-delete:hover {
    background: transparent;
    color: #A33E39;
    text-decoration: underline;
}

/* CHAT KOSONG */
.chat-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 260px;
    color: #829889;
    text-align: center;
}

.empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 65px;
    height: 65px;
    margin-bottom: 14px;
    border-radius: 22px;
    background: #E1F0E2;
    color: #347A59;
    font-size: 27px;
}

.chat-empty strong {
    margin-bottom: 7px;
    color: #245C46;
    font-size: 13px;
}

.chat-empty span {
    font-size: 11px;
}

/* FORM KIRIM PESAN */
.send-content {
    padding: 21px;
}

.send-description {
    margin: 0 0 19px;
    color: #829889;
    font-size: 11px;
    line-height: 1.7;
}

.send-form textarea {
    display: block;
    width: 100%;
    min-height: 110px;
    box-sizing: border-box;
    padding: 14px;
    border: 1px solid #DCEBDD;
    border-radius: 13px;
    outline: none;
    resize: vertical;
    background: #FFFFFF;
    color: #304D3B;
    font-family: inherit;
    font-size: 12px;
    line-height: 1.8;
    transition: .2s;
}

.send-form textarea:focus {
    border-color: #72A77D;
    box-shadow: 0 0 0 3px rgba(52,122,89,.12);
}

.send-form textarea::placeholder {
    color: #A0B2A3;
}

/* UPLOAD */
.upload-area {
    margin-top: 17px;
    padding: 15px;
    border: 1px dashed #AFCDB4;
    border-radius: 13px;
    background: #F1F7F1;
}

.upload-label {
    display: block;
    margin-bottom: 10px;
    color: #245C46;
    font-size: 11px;
    font-weight: 750;
}

.upload-area input {
    display: block;
    width: 100%;
    color: #718A77;
    font-size: 11px;
}

.upload-info {
    display: block;
    margin-top: 9px;
    color: #829889;
    font-size: 10px;
    line-height: 1.6;
}

.send-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 19px;
}

.send-hint {
    color: #829889;
    font-size: 10px;
}

.btn-send {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 43px;
    padding: 0 21px;
    border: none;
    border-radius: 11px;
    background: #347A59;
    color: white;
    font-family: inherit;
    font-size: 12px;
    font-weight: 750;
    cursor: pointer;
    transition: .2s;
}

.btn-send:hover {
    background: #245C46;
    transform: translateY(-2px);
    box-shadow: 0 5px 13px rgba(36,92,70,.18);
}

/* NOTIFIKASI ERROR */
.error-box {
    margin: 0 21px 18px;
    padding: 13px 15px;
    border: 1px solid #F1D1CE;
    border-radius: 11px;
    background: #FFF2F0;
    color: #B94C45;
    font-size: 11px;
    line-height: 1.8;
}

/* NOTIFIKASI URUNGKAN */
.undo-toast {
    position: fixed;
    bottom: 25px;
    left: 50%;
    z-index: 999;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    width: calc(100% - 30px);
    max-width: 420px;
    box-sizing: border-box;
    padding: 15px 18px;
    transform: translateX(-50%);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 13px;
    background: #245C46;
    color: white;
    box-shadow: 0 8px 30px rgba(0,0,0,.17);
    font-size: 12px;
}

.undo-button {
    padding: 6px;
    border: none;
    background: transparent;
    color: #BCE5C4;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
}

.undo-button:hover {
    background: transparent;
    color: white;
}

/* RESPONSIVE */
@media(max-width:600px) {
    .conversation-hero {
        padding: 22px 19px;
    }

    .hero-title {
        font-size: 20px;
    }

    .conversation-heading {
        padding: 16px;
    }

    .chat-window {
        min-height: 300px;
        max-height: 520px;
        padding: 17px 12px;
    }

    .chat-bubble {
        max-width: 88%;
    }

    .send-content {
        padding: 17px;
    }

    .send-bottom {
        align-items: stretch;
        flex-direction: column;
    }

    .btn-send {
        width: 100%;
    }
}

</style>

<div class="conversation-page">

    <!-- HEADER LAPORAN -->
    <div class="conversation-hero">

        <div class="hero-top">

            <div>
                <span class="hero-label">DETAIL LAPORAN</span>

                <h2 class="hero-title">
                    {{ $laporan->judul }}
                </h2>

                <span class="hero-category">
                    <span>●</span>
                    {{ $laporan->kategori->nama_kategori }}
                </span>
            </div>

            <a href="{{ url('/siswa/laporan') }}" class="back-link">
                ← Kembali
            </a>

        </div>

        <span class="hero-date">
            Dibuat pada {{ $laporan->created_at->format('d M Y, H:i') }}
        </span>

    </div>

    @php
        $pesanAktif = $laporan->pesan->whereNull('dihapus_pada');
    @endphp

    <!-- RUANG PERCAKAPAN -->
    <div class="conversation-card">

        <div class="conversation-heading">

            <div class="heading-left">
                <div class="heading-icon">💬</div>

                <div>
                    <h3>Ruang Percakapan</h3>
                    <p>Diskusi bersama wali kelas</p>
                </div>
            </div>

            <span class="chat-status">● Percakapan</span>

        </div>

        <div class="chat-window" id="chatWindow">

            @forelse ($pesanAktif as $pesan)

                <div class="message-row {{ $pesan->pengirim === 'siswa' ? 'student' : 'admin' }}">

                    <div class="chat-bubble">

                        <span class="sender-name">
                            {{ $pesan->pengirim === 'siswa' ? 'Kamu' : 'Wali Kelas' }}
                        </span>

                        @if ($pesan->isi_pesan)
                            <p class="message-text">{{ $pesan->isi_pesan }}</p>
                        @endif

                        <!-- LAMPIRAN -->
                        @foreach ($pesan->lampiran as $file)

                            @if ($file->jenis_file === 'foto')

                                <img
                                    src="{{ asset('storage/' . $file->path_file) }}"
                                    alt="Lampiran foto"
                                    class="chat-attachment"
                                    loading="lazy"
                                >

                            @elseif ($file->jenis_file === 'video')

                                <video controls class="chat-attachment">
                                    <source src="{{ asset('storage/' . $file->path_file) }}">
                                    Browser tidak mendukung video.
                                </video>

                            @endif

                        @endforeach

                        <!-- WAKTU DAN STATUS PESAN -->
                        <div class="message-time">

                            {{ $pesan->terkirim_pada->format('H:i') }}

                            @if ($pesan->pengirim === 'siswa')

                                @if ($pesan->dibaca_pada)
                                    <span class="message-tick" style="color:#2585DF;">✓✓</span>

                                @elseif ($pesan->diterima_pada)
                                    <span class="message-tick" style="color:#849188;">✓✓</span>

                                @else
                                    <span class="message-tick" style="color:#849188;">✓</span>
                                @endif

                            @endif

                        </div>

                        <!-- HAPUS PESAN SISWA -->
                        @if ($pesan->pengirim === 'siswa')

                           <form
                            action="{{ url('/siswa/laporan/' . $laporan->id_laporan . '/pesan/' . $pesan->id_pesan) }}"
                            method="POST"
                               style="text-align:right;"
                             >
                          @csrf
                           @method('DELETE')

                             <button type="submit" class="message-delete">
                            Hapus Pesan
                          </button>
                           </form>
                        @endif

                    </div>

                </div>

            @empty

                <div class="chat-empty">
                    <div class="empty-icon">💬</div>
                    <strong>Belum ada percakapan</strong>
                    <span>Kirim pesan pertama untuk memulai diskusi.</span>
                </div>

            @endforelse

        </div>

    </div>

    <!-- FORM KIRIM PESAN -->
    <div class="conversation-card">

        <div class="conversation-heading">
            <div class="heading-left">
                <div class="heading-icon">✉️</div>

                <div>
                    <h3>Kirim Pesan</h3>
                    <p>Sampaikan pesan kepada wali kelas</p>
                </div>
            </div>
        </div>

        <div class="send-content">

            <p class="send-description">
                Tuliskan pesan atau tambahkan foto dan video jika diperlukan.
            </p>

            @if ($errors->any())
                <div class="error-box">
                    <strong>Pesan belum dapat dikirim:</strong>

                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form
                class="send-form"
                action="{{ url('/siswa/laporan/' . $laporan->id_laporan . '/pesan') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <textarea
                    name="isi_pesan"
                    placeholder="Tulis pesan kepada wali kelas..."
                >{{ old('isi_pesan') }}</textarea>

                <div class="upload-area">

                    <label for="lampiran" class="upload-label">
                        📎 Tambahkan Foto atau Video
                    </label>

                    <input
                        type="file"
                        name="lampiran[]"
                        id="lampiran"
                        accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm"
                        multiple
                    >

                    <small id="file-warning" style="display:none; color:#c45c5c; margin-top:8px;">
                     Maksimal 5 file dalam satu pesan!
                    </small>

                    <small class="upload-info">
                        Maksimal 5 file, masing-masing maksimal 20 MB.
                    </small>

                </div>

                <div class="send-bottom">

                    <span class="send-hint">
                        Pastikan pesanmu sudah benar sebelum dikirim.
                    </span>

                    <button type="submit" class="btn-send">
                        Kirim Pesan <span>➤</span>
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- NOTIFIKASI URUNGKAN -->
@if (session('hapus_pesan_id'))

    <div class="undo-toast" id="undoToast">

        <span>✓ Pesan berhasil dihapus.</span>

        <form
            action="{{ url('/siswa/laporan/' . $laporan->id_laporan . '/pesan/' . session('hapus_pesan_id') . '/undo') }}"
            method="POST"
        >
            @csrf

            <button type="submit" class="undo-button">
                URUNGKAN
            </button>
        </form>

    </div>

    <script>
        setTimeout(function () {
            const toast = document.getElementById('undoToast');

            if (toast) {
                toast.remove();
            }
        }, 10000);
    </script>

@endif

<script>
    const chatWindow = document.getElementById('chatWindow');

    if (chatWindow) {
        chatWindow.scrollTop = chatWindow.scrollHeight;
    }
</script>

<script>
    const lampiranInput = document.getElementById('lampiran');
    const fileWarning = document.getElementById('file-warning');

    lampiranInput.addEventListener('change', function () {
        if (this.files.length > 5) {
            alert('Maksimal hanya boleh memilih 5 file!');

            this.value = '';
            fileWarning.style.display = 'block';
        } else {
            fileWarning.style.display = 'none';
        }
    });
</script>

@endsection
