
@extends('layouts.siswa')

@section('title', 'Buat Laporan')
@section('page-title', 'Buat Laporan Baru')

@section('content')


<style>
    .report-page {
        color: #254B39;
    }

    .report-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        margin-bottom: 25px;
        border-radius: 22px;
        background: linear-gradient(120deg, #245C46, #347A59 65%, #72A77D);
        color: white;
    }

    .report-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: -45px;
        top: -75px;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
    }

    .report-hero h2 {
        position: relative;
        z-index: 1;
        font-size: 25px;
        margin: 0 0 9px;
    }

    .report-hero p {
        position: relative;
        z-index: 1;
        max-width: 570px;
        margin: 0;
        color: #E1F0E3;
        font-size: 13px;
        line-height: 1.8;
    }

    .report-card {
        padding: 28px;
        background: #FFFFFF;
        border: 1px solid #DCEBDD;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(36, 92, 70, .06);
    }

    .form-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 20px;
        margin-bottom: 25px;
        border-bottom: 1px solid #E6EFE5;
    }

    .form-heading-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #DCEBDD;
        font-size: 20px;
    }

    .form-heading h3 {
        margin: 0 0 4px;
        font-size: 16px;
        color: #245C46;
    }

    .form-heading p {
        margin: 0;
        color: #829889;
        font-size: 11px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        margin-bottom: 11px;
        color: #315B43;
        font-size: 13px;
        font-weight: 700;
    }

    .required-mark {
        color: #D66B62;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .category-option {
        position: relative;
        min-width: 0;
    }

    .category-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .category-label {
        min-height: 65px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        border: 1px solid #DCEBDD;
        border-radius: 13px;
        background: #FFFFFF;
        cursor: pointer;
        transition: .2s ease;
    }

    .category-label:hover {
        border-color: #91B99A;
        background: #F3F8F1;
        transform: translateY(-2px);
    }

    .category-dot {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .category-name {
        flex: 1;
        color: #466451;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.5;
    }

    .category-check {
        display: none;
        color: #347A59;
        font-size: 15px;
        font-weight: 800;
    }

    .category-option input:checked + .category-label {
        border-color: #57916A;
        background: #EAF3E9;
        box-shadow: 0 0 0 2px rgba(52, 122, 89, .10);
    }

    .category-option input:checked + .category-label .category-check {
        display: block;
    }

    .category-option input:focus-visible + .category-label {
        outline: 3px solid #B9D9BE;
        outline-offset: 3px;
    }

    .report-input,
    .report-textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 14px 15px;
        border: 1px solid #DCEBDD;
        border-radius: 12px;
        outline: none;
        background: #FFFFFF;
        color: #254B39;
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
    }

    .report-input {
        min-height: 48px;
    }

    .report-textarea {
        min-height: 165px;
        resize: vertical;
        line-height: 1.8;
    }

    .report-input:focus,
    .report-textarea:focus {
        border-color: #57916A;
        box-shadow: 0 0 0 3px rgba(52, 122, 89, .12);
    }

    .report-input::placeholder,
    .report-textarea::placeholder {
        color: #A0B3A3;
    }

    .form-hint {
        display: block;
        margin-top: 9px;
        color: #829889;
        font-size: 11px;
        line-height: 1.7;
    }

    .error-box {
        padding: 14px 17px;
        margin-bottom: 22px;
        border: 1px solid #F2D1CE;
        border-radius: 12px;
        background: #FFF2F0;
        color: #B94C45;
        font-size: 12px;
        line-height: 1.8;
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 22px;
        border-top: 1px solid #E6EFE5;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 0 23px;
        border: none;
        border-radius: 11px;
        background: #347A59;
        color: white;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .btn-submit:hover {
        background: #245C46;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(36, 92, 70, .2);
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 20px;
        border: 1px solid #DCEBDD;
        border-radius: 11px;
        color: #52745C;
        background: #FFFFFF;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        transition: .2s ease;
    }

    .btn-back:hover {
        background: #EDF5ED;
    }

    .privacy-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-top: 20px;
        padding: 15px;
        border-radius: 12px;
        background: #EAF3E9;
        color: #64816B;
        font-size: 11px;
        line-height: 1.7;
    }

    .privacy-note span:first-child {
        font-size: 17px;
    }

    @media (max-width: 600px) {
        .report-hero {
            padding: 24px 21px;
        }

        .report-hero h2 {
            font-size: 21px;
        }

        .report-card {
            padding: 20px 16px;
        }

        .category-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-submit,
        .btn-back {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="report-page">

    <!-- HEADER -->
    <div class="report-hero">
        <h2>Sampaikan Laporanmu 🌿</h2>
        <p>
            Setiap cerita dan masukanmu berarti. Sampaikan apa yang ingin
            kamu ceritakan kepada wali kelas melalui ruang laporan ini.
        </p>
    </div>

    <!-- FORM -->
    <div class="report-card">

        <div class="form-heading">
            <div class="form-heading-icon">📝</div>
            <div>
                <h3>Formulir Laporan</h3>
                <p>Lengkapi informasi berikut dengan jelas.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali laporanmu:</strong>

                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/siswa/buat-laporan') }}" method="POST">
            @csrf

            <!-- KATEGORI -->
            <div class="form-group">

                <label class="form-label">
                    Kategori Laporan <span class="required-mark">*</span>
                </label>

                <div class="category-grid">

                    @foreach ($kategori as $item)
                        <div class="category-option">

                            <input
                                type="radio"
                                id="kategori-{{ $item->id_kategori }}"
                                name="id_kategori"
                                value="{{ $item->id_kategori }}"
                                required
                                @checked(old('id_kategori') == $item->id_kategori)
                            >

                            <label
                                for="kategori-{{ $item->id_kategori }}"
                                class="category-label"
                            >
                                <span
                                    class="category-dot"
                                    style="background: {{ $item->warna }};"
                                ></span>

                                <span class="category-name">
                                    {{ $item->nama_kategori }}
                                </span>

                                <span class="category-check">✓</span>
                            </label>

                        </div>
                    @endforeach

                </div>

                <small class="form-hint">
                    Pilih kategori yang paling sesuai dengan laporanmu.
                </small>

            </div>

            <!-- JUDUL -->
            <div class="form-group">

                <label for="judul" class="form-label">
                    Judul Laporan <span class="required-mark">*</span>
                </label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    class="report-input"
                    maxlength="150"
                    value="{{ old('judul') }}"
                    placeholder="Contoh: Kesulitan memahami materi pelajaran"
                    required
                >

                <small class="form-hint">
                    Buat judul singkat yang menggambarkan isi laporan.
                </small>

            </div>

            <!-- ISI LAPORAN -->
            <div class="form-group">

                <label for="isi_laporan" class="form-label">
                    Isi Laporan <span class="required-mark">*</span>
                </label>

                <textarea
                    name="isi_laporan"
                    id="isi_laporan"
                    class="report-textarea"
                    rows="7"
                    placeholder="Ceritakan permasalahan, pengalaman, atau masukanmu secara jelas..."
                    required
                >{{ old('isi_laporan') }}</textarea>

                <small class="form-hint">
                    Sampaikan informasi yang sesuai agar wali kelas dapat memahami dan menindaklanjuti laporanmu.
                </small>

            </div>

            <!-- TOMBOL -->
            <div class="form-actions">

                <button type="submit" class="btn-submit">
                    <span>➤</span>
                    Kirim Laporan
                </button>

                <a href="{{ url('/siswa') }}" class="btn-back">
                    Kembali
                </a>

            </div>

        </form>

        <!-- CATATAN -->
        <div class="privacy-note">
            <span>🔒</span>
            <span>
                Laporanmu akan diteruskan kepada wali kelas. Sampaikan
                informasi dengan jujur dan gunakan bahasa yang baik.
            </span>
        </div>

    </div>

</div>

@endsection
