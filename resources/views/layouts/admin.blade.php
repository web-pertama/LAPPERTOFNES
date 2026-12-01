
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin') | LAPPERTOFNES</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="admin-container">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <div class="admin-brand">
                LAPPERTOFNES<span>.</span>
            </div>

            <p class="admin-menu-label">MENU UTAMA</p>

           
<nav class="admin-navigation">

    <a href="{{ url('/admin/dashboard') }}"
       class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

<a href="{{ url('/admin/laporan') }}"
   class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">
    Kelola Laporan
</a>


    <a href="{{ url('/admin/arsip') }}"
       class="{{ request()->is('admin/arsip') ? 'active' : '' }}">
        Arsip Percakapan
    </a>

    <a href="{{ url('/admin/token') }}"
       class="{{ request()->is('admin/token') ? 'active' : '' }}">
        Token Akses
    </a>

</nav>

            <div class="admin-sidebar-footer">

                <form action="{{ url('/admin/logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout">
                        Logout
                    </button>
                </form>

                <p>Ruang Pengelolaan Laporan</p>

            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <main class="admin-main">

            <header class="admin-topbar">
                <h2>@yield('page-title', 'Dashboard Wali Kelas')</h2>
                <span>Panel Wali Kelas</span>
            </header>

            <section class="admin-content">
                @yield('content')
            </section>

        </main>

    </div>

</body>
</html>
