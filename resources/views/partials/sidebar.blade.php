<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
        }

        .wrapper {
            display: flex;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            color: #fff;
            height: 100vh;
            position: fixed;
            transition: transform .3s ease;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .sidebar.closed {
            transform: translateX(-260px);
        }

        .sidebar-header {
            padding: 24px 20px;
            font-size: 22px;
            font-weight: 700;
            background: rgba(0, 0, 0, 0.2);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            letter-spacing: 0.5px;
        }

        .menu {
            padding: 16px 12px;
            flex-grow: 1;
        }

        .menu-item {
            margin-bottom: 6px;
        }

        .menu a,
        .menu button {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px 16px;
            color: #e5e7eb;
            background: none;
            border: none;
            text-decoration: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.2s ease;
            text-align: left;
            gap: 12px;
        }

        .menu a:hover,
        .menu button:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(3px);
        }

        .menu a.active,
        .menu button.active {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
            border-left: 3px solid #3b82f6;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 18px;
            opacity: 0.8;
        }

        .menu-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
            font-size: 12px;
            opacity: 0.7;
        }

        .menu-arrow.rotated {
            transform: rotate(90deg);
        }

        .submenu {
            display: none;
            margin-left: 8px;
            margin-top: 4px;
            padding-left: 28px;
            border-left: 1px solid rgba(255, 255, 255, 0.1);
        }

        .submenu a {
            font-size: 14px;
            padding: 10px 16px;
            background: transparent;
            margin-bottom: 2px;
            position: relative;
        }

        .submenu a::before {
            content: "";
            position: absolute;
            left: -4px;
            top: 50%;
            transform: translateY(-50%);
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
        }

        .submenu a:hover::before {
            background: #3b82f6;
        }

        .submenu a.active {
            background: transparent;
            color: #e5e7eb;
            /* teks normal */
        }

        .submenu a.active::before {
            background: #3b82f6;
            /* titik aktif */
            box-shadow: 0 0 6px rgba(59, 130, 246, 0.8);
        }

        .submenu a:hover {
            color: #ffffff;
        }

        .submenu a:hover::before {
            background: #3b82f6;
        }

        .submenu.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logout Button */
        .logout-section {
            padding: 16px 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 12px 16px;
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.2s ease;
            gap: 10px;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.3);
            color: #fecaca;
            transform: translateY(-2px);
        }

        .logout-icon {
            font-size: 18px;
        }

        /* Main */
        .main {
            margin-left: 260px;
            width: 100%;
            transition: margin-left .3s ease;
        }

        .main.full {
            margin-left: 0;
        }

        .topbar {
            background: #fff;
            padding: 2px 5px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .2);
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .toggle-btn {
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.2s ease;
        }

        .toggle-btn:hover {
            background: #f3f4f6;
        }

        .header-flex {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logo-cendrawasih {
            width: 420px;
            height: auto;
        }

        /* Tombol submenu level 2 */
        .submenu-btn {
            width: 100%;
            padding: 10px 16px;
            background: none;
            border: none;
            color: #e5e7eb;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .submenu-btn:hover {
            color: #ffffff;
        }

        /* Submenu level 2 */
        .submenu.nested {
            margin-left: 12px;
            padding-left: 24px;
            border-left: 1px dashed rgba(255, 255, 255, 0.15);
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <!-- SIDEBAR - Diperbarui -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header header-flex">
                <img src="{{ asset('images/01.png') }}" alt="Cendrawasih" class="logo-cendrawasih">
            </div>


            <div class="menu">
                <div class="menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-gauge-high"></i></span>
                        Dashboard
                    </a>
                </div>

                <div class="menu-item">
                    <button onclick="toggleSub('home')" id="home-btn">
                        <span class="menu-icon"><i class="fa-solid fa-house"></i></span>
                        Home
                        <span class="menu-arrow" id="home-arrow">▸</span>
                    </button>
                    <div class="submenu" id="home">
                        <a href="{{ route('admin.hero') }}"
                            class="{{ request()->routeIs('admin.hero') ? 'active' : '' }}">Hero</a>
                        <a href="{{ route('admin.sambutan') }}"
                            class="{{ request()->routeIs('admin.sambutan') ? 'active' : '' }}">Kata Sambutan</a>
                    </div>
                </div>

                <div class="menu-item">
                    <a href="{{ route('admin.visimisi') }}"
                        class="{{ request()->routeIs('admin.visimisi') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-bullseye"></i></span>
                        Visi & Misi
                    </a>

                </div>

                <div class="menu-item">
                    <button onclick="toggleSub('profil')" id="profil-btn">
                        <span class="menu-icon"><i class="fa-solid fa-user-group"></i></span>
                        Profil
                        <span class="menu-arrow" id="profil-arrow">▸</span>
                    </button>

                    <div class="submenu" id="profil">
                        <a href="{{ route('admin.tentang') }}"
                            class="{{ request()->routeIs('admin.tentang') ? 'active' : '' }}">
                            Tentang PKK
                        </a>

                        <a href="{{ route('admin.sejarah') }}"
                            class="{{ request()->routeIs('admin.sejarah') ? 'active' : '' }}">
                            Sejarah Singkat PKK
                        </a>

                        <!-- DROPDOWN LEVEL 2 -->
                        <button onclick="toggleSub('pemimpin-pengurus')" id="pemimpin-pengurus-btn" class="submenu-btn">
                            Profil Pemimpin & Pengurus
                            <span class="menu-arrow" id="pemimpin-pengurus-arrow">▸</span>
                        </button>

                        <div class="submenu nested" id="pemimpin-pengurus">
                            <a href="{{ route('admin.pemimpin') }}"
                                class="{{ request()->routeIs('admin.pemimpin') ? 'active' : '' }}">
                                Pemimpin
                            </a>

                            <a href="{{ route('admin.pengurus') }}"
                                class="{{ request()->routeIs('admin.pengurus') ? 'active' : '' }}">
                                Pengurus
                            </a>
                        </div>

                        <a href="{{ route('admin.pembina') }}"
                            class="{{ request()->routeIs('admin.pembina') ? 'active' : '' }}">Profil Pembina PKK</a>
                        <a href="{{ route('admin.atributMars') }}"
                            class="{{ request()->routeIs('admin.atributMars') ? 'active' : '' }}">Atribut & Mars PKK</a>
                    </div>
                </div>


                <div class="menu-item">
                    <button onclick="toggleSub('pokja')" id="pokja-btn">
                        <span class="menu-icon"><i class="fa-solid fa-users"></i></span>
                        POKJA
                        <span class="menu-arrow" id="pokja-arrow">▸</span>
                    </button>

                    <div class="submenu" id="pokja">

                        <!-- POKJA I -->
                        <button onclick="toggleSub('pokja1')" id="pokja1-btn" class="submenu-btn">
                            POKJA I
                            <span class="menu-arrow" id="pokja1-arrow">▸</span>
                        </button>
                        <div class="submenu nested" id="pokja1">
                            <a href="{{ route('admin.pokja1.konten') }}"
                                class="{{ request()->routeIs('admin.pokja1.konten') ? 'active' : '' }}">Konten</a>
                            <a href="{{ route('admin.pokja1.anggota') }}"
                                class="{{ request()->routeIs('admin.pokja1.anggota') ? 'active' : '' }}">Anggota</a>
                        </div>

                        <!-- POKJA II -->
                        <button onclick="toggleSub('pokja2')" id="pokja2-btn" class="submenu-btn">
                            POKJA II
                            <span class="menu-arrow" id="pokja2-arrow">▸</span>
                        </button>
                        <div class="submenu nested" id="pokja2">
                            <a href="{{ route('admin.pokja2.konten') }}"
                                class="{{ request()->routeIs('admin.pokja2.konten') ? 'active' : '' }}">Konten</a>
                            <a href="{{ route('admin.pokja2.anggota') }}"
                                class="{{ request()->routeIs('admin.pokja2.anggota') ? 'active' : '' }}">Anggota</a>
                        </div>

                        <!-- POKJA III -->
                        <button onclick="toggleSub('pokja3')" id="pokja3-btn" class="submenu-btn">
                            POKJA III
                            <span class="menu-arrow" id="pokja3-arrow">▸</span>
                        </button>
                        <div class="submenu nested" id="pokja3">
                            <a href="{{ route('admin.pokja3.konten') }}"
                                class="{{ request()->routeIs('admin.pokja3.konten') ? 'active' : '' }}">Konten</a>
                            <a href="{{ route('admin.pokja3.anggota') }}"
                                class="{{ request()->routeIs('admin.pokja3.anggota') ? 'active' : '' }}">Anggota</a>
                        </div>

                        <!-- POKJA IV -->
                        <button onclick="toggleSub('pokja4')" id="pokja4-btn" class="submenu-btn">
                            POKJA IV
                            <span class="menu-arrow" id="pokja4-arrow">▸</span>
                        </button>
                        <div class="submenu nested" id="pokja4">
                            <a href="{{ route('admin.pokja4.konten') }}"
                                class="{{ request()->routeIs('admin.pokja4.konten') ? 'active' : '' }}">Konten</a>
                            <a href="{{ route('admin.pokja4.anggota') }}"
                                class="{{ request()->routeIs('admin.pokja4.anggota') ? 'active' : '' }}">Anggota</a>
                        </div>

                    </div>
                </div>


                <div class="menu-item">
                    <button onclick="toggleSub('sekretariat')" id="sekretariat-btn">
                        <span class="menu-icon"><i class="fa-solid fa-building"></i></span>
                        Sekretariat
                        <span class="menu-arrow" id="sekretariat-arrow">▸</span>
                    </button>
                    <div class="submenu" id="sekretariat">
                        <a href="{{ route('admin.sekretariat') }}"
                            class="{{ request()->routeIs('admin.sekretariat') ? 'active' : '' }}">Sekretariat</a>
                        <a href="{{ route('admin.poksus') }}">POKSUS</a>
                    </div>
                </div>

                <div class="menu-item">
                    <button onclick="toggleSub('informasi')" id="informasi-btn">
                        <span class="menu-icon"><i class="fa-solid fa-bullhorn"></i></span>
                        Informasi
                        <span class="menu-arrow" id="informasi-arrow">▸</span>
                    </button>
                    <div class="submenu" id="informasi">
                        <a href="{{ route('admin.berita') }}">Berita</a>
                        <a href="{{ route('admin.pengumuman') }}">Pengumuman</a>
                        <a href="{{ route('admin.agenda') }}">Agenda</a>
                    </div>
                </div>

                <div class="menu-item">
                    <a href="{{ route('admin.download') }}"
                        class="{{ request()->routeIs('admin.download') ? 'active' : '' }}">
                        <span class="menu-icon"><i class="fa-solid fa-download"></i></span>
                        Unduh
                    </a>
                </div>

                <div class="menu-item">
                    <a href="{{ route('admin.kontak') }}">
                        <span class="menu-icon"><i class="fa-solid fa-phone"></i></span>
                        Kontak
                    </a>
                </div>
            </div>

            <div class="logout-section">
                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="button" class="logout-btn" onclick="confirmLogout()">
                        <span class="logout-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <!-- MAIN -->
        <main class="main" id="main">
            <div class="topbar">
                <span class="toggle-btn" onclick="toggleSidebar()">☰</span>
            </div>
        </main>

    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('closed');
            document.getElementById('main').classList.toggle('full');
        }

        function toggleSub(id) {
            const submenu = document.getElementById(id);
            const arrow = document.getElementById(id + '-arrow');
            const button = document.getElementById(id + '-btn');

            const isOpen = submenu.classList.contains('show');
            const isNested = submenu.classList.contains('nested');

            // JIKA SUDAH TERBUKA → TUTUP
            if (isOpen) {
                submenu.classList.remove('show');
                arrow.classList.remove('rotated');
                button.classList.remove('active');
                return;
            }

            // JIKA BELUM TERBUKA & BUKAN NESTED → TUTUP YANG LAIN
            if (!isNested) {
                document.querySelectorAll('.submenu.show').forEach(item => {
                    if (!item.classList.contains('nested')) {
                        item.classList.remove('show');
                        const otherArrow = document.getElementById(item.id + '-arrow');
                        const otherBtn = document.getElementById(item.id + '-btn');
                        if (otherArrow) otherArrow.classList.remove('rotated');
                        if (otherBtn) otherBtn.classList.remove('active');
                    }
                });
            }

            // BUKA SUBMENU YANG DIKLIK
            submenu.classList.add('show');
            arrow.classList.add('rotated');
            button.classList.add('active');
        }
    </script>

    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Logout',
                text: 'Apakah Anda yakin ingin keluar?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#eb2525ff',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {

                    Swal.fire({
                        title: 'Berhasil Logout',
                        text: 'Anda akan diarahkan ke halaman login',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false,
                        allowOutsideClick: false
                    });

                    setTimeout(() => {
                        document.getElementById('logout-form').submit();
                    }, 1500);
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>