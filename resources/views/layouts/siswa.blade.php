
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Siswa') | LAPPERTOFNES</title>

    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
</head>
<body>

    <div class="app-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                LAPPERTOFNES
            </div>

            <p class="menu-label">MENU UTAMA</p>

            <nav>
                <a href="{{ url('/siswa') }}">Dashboard</a>
                <a href="{{ url('/siswa/buat-laporan') }}">Buat Laporan</a>
                <a href="{{ url('/siswa/laporan') }}">Laporan Saya</a>
            </nav>

            <div class="sidebar-footer">
                Sistem Laporan Kelas
            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="main-content">

            <header class="topbar">
                <h2>@yield('page-title', 'Dashboard Siswa')</h2>
                <span>Ruang Laporan Siswa</span>
            </header>

            <section class="content">
                @yield('content')
            </section>

        </main>

    </div>

    <script src="{{ asset('js/siswa.js') }}"></script>

</body>
</html>
