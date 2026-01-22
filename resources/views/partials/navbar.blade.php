<style>
/* ================= GLOBAL ================= */
html,
body {
    overflow-x: hidden;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
}

* {
    box-sizing: border-box;
}

/* ================= NAVBAR FIXED ================= */
header#navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 9999;
    background: #ffffff;
    transition: all 0.3s ease;
}

header#navbar.scrolled {
    box-shadow: 0 4px 14px rgba(14, 165, 233, 0.25);
    backdrop-filter: blur(6px);
}

/* ================= TOPBAR ================= */
.topbar {
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
}

.topbar-inner {
    max-width: 1500px;
    margin: auto;
    padding: 10px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.topbar-left img {
    height: 60px;
}

.topbar-text .title {
    font-weight: 700;
    font-size: 16px;
    color: #0f172a;
    ;
}

.topbar-text .subtitle {
    font-weight: 600;
    font-size: 14px;
    color: #575b5f;
}

.topbar-right {
    font-weight: 600;
    font-size: 16px;
    color: #000000;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* ================= MAIN NAVBAR ================= */
.main-navbar {
    background: #1e2939;
}

/* ================= MENU UTAMA NAVBAR ================= */
.main-navbar>div>nav>a,
.main-navbar .dropdown-button {
    color: #ffffff;
}


/* ================= DESKTOP MENU ================= */
nav a,
.dropdown-button {
    position: relative;
    font-weight: 500;
    transition: color 0.3s ease;
    cursor: pointer;
}

/* UNDERLINE */
nav a::after,
.dropdown-button::after {
    content: "";
    position: absolute;
    width: 0;
    height: 2px;
    left: 50%;
    bottom: -6px;
    background: linear-gradient(to right, #38bdf8, #38bdf8);
    transform: translateX(-50%);
    transition: all 0.35s ease;
    border-radius: 2px;
}

nav a:hover::after,
.dropdown-button:hover::after {
    width: 100%;
}

nav a:hover,
.dropdown-button:hover {
    color: #38bdf8;
}

/* ================= DROPDOWN ================= */
.dropdown {
    position: relative;
}

.dropdown-content {
    position: absolute;
    top: 140%;
    left: 0;
    min-width: 230px;
    background: rgb(255, 255, 255);
    border-radius: 3px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    opacity: 0;
    visibility: hidden;
    transform: translateY(15px);
    transition: all 0.3s ease;
    overflow: hidden;
    z-index: 50;
    text-align: left;
}

.dropdown-content a {
    display: block;
    padding: 12px 18px;
    font-size: 14px;
    color: #000000;
    transition: all 0.3s ease;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
    /* GARIS PEMISAH */
}

/* Hilangkan garis di item terakhir */
.dropdown-content a:last-child {
    border-bottom: none;
}

.dropdown-content a:hover {
    background: #e0f2fe;
    color: #0ea5e9;
    padding-left: 26px;
}


.dropdown:hover .dropdown-content {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* ================= MOBILE MENU ================= */
#mobileMenu {
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height 0.45s ease, opacity 0.3s ease;
}

#mobileMenu.show {
    max-height: 1000px;
    opacity: 1;
}

.mobile-menu-item {
    display: flex;
    justify-content: space-between;
    padding: 14px 0;
    font-weight: 500;
    cursor: pointer;
}

.submenu {
    display: none;
    flex-direction: column;
    padding-left: 18px;

}

.menu-divider {
    border-bottom: 1px solid #e5e7eb;
}

/* ================= STRIP WARNA ================= */
.color-strip {
    display: flex;
    height: 6px;
}

.strip-red {
    background: #dc2626;
}

.strip-yellow {
    background: #facc15;
}

.strip-green {
    background: #22c55e;
}

/* ================= MOBILE HEADER FIX ================= */
@media (max-width: 768px) {

    /* Topbar jadi satu baris */
    .topbar-inner {
        padding: 10px 16px;
        gap: 10px;
    }

    .topbar-left {
        gap: 10px;
    }

    .topbar-left img {
        height: 40px;
        flex-shrink: 0;
    }

    .topbar-text .title {
        font-size: 16px;
        font-weight: 700;
        line-height: 1.2;
    }

    .topbar-text .subtitle {
        font-size: 11px;
        line-height: 1.2;
    }

    /* Jam disembunyikan di mobile (biar rapi) */
    .topbar-right {
        display: none;
    }

    /* Navbar bawah lebih ramping */
    .main-navbar .flex {
        padding: 10px 16px;
    }
}
</style>


<header id="navbar">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-inner">
            <div class="topbar-left">
                <img src="{{ asset('images/logoPKK2.png') }}" alt="logo">
                <div class="topbar-text">
                    <div class="title">Pemberdayaan & Kesejahteraan Keluarga</div>
                    <div class="subtitle">Provinsi Papua Selatan</div>
                </div>
            </div>

            <div class="topbar-right">
                <span id="tanggalJam">SENIN, 12 JANUARI 2026, 10:53:48</span>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR (ISI = KODE NAVBAR KAMU TANPA DIUBAH) -->
    <div class="main-navbar">
        <div class="w-full max-w-[1500px] mx-auto flex items-center justify-center py-4 px-10">

            <!-- Desktop Menu -->
            <nav class="hidden md:flex gap-6">
                <a href="{{ route('umum.index') }}">Home</a>

                <a href="{{ route('visi-misi') }}">Visi & Misi</a>

                <div class="dropdown relative">
                    <button class="dropdown-button">Profil &#129171;</button>
                    <div class="dropdown-content">
                        <a href="{{ route('tentangPKK') }}">Tentang PKK</a>
                        <a href="{{ route('sejarahSingkat') }}">Sejarah Singkat PKK</a>
                        <a href="{{ route('profilKetuaPengurus') }}">Profil Ketua & Pengurus PKK</a>
                        <a href="{{ route('profilKetuaPembina') }}">Profil Pembina PKK</a>
                        <a href="{{ route('atributMars') }}">Atribut & Mars PKK</a>
                    </div>
                </div>


                <div class="dropdown relative">
                    <button class="dropdown-button">POKJA PKK &#129171;</button>
                    <div class="dropdown-content">
                        <a href="{{ route('pokja1') }}">Pokja I</a>
                        <a href="{{ route('pokja2') }}">Pokja II</a>
                        <a href="{{ route('pokja3') }}">Pokja III</a>
                        <a href="{{ route('pokja4') }}">Pokja IV</a>
                    </div>
                </div>

                <div class="dropdown relative">
                    <button class="dropdown-button">Sekretariat &#129171;</button>
                    <div class="dropdown-content">
                        <a href="{{ route('sekretariat') }}">Sekretariat</a>
                        <a href="{{ route('poksus') }}">Poksus</a>
                    </div>
                </div>

                <div class="dropdown relative">
                    <button class="dropdown-button">Informasi &#129171;</button>
                    <div class="dropdown-content">
                        <a href="{{ route('berita') }}">Berita</a>
                        <a href="{{ route('pengumuman') }}">Pengumuman</a>
                        <a href="{{ route('agendaUmum') }}">Agenda</a>
                    </div>
                </div>

                <a href="{{ route('download') }}">Unduh</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </nav>


        </div>

        <div>
            <!-- Hamburger -->
            <button id="hamburger" class="md:hidden flex items-center focus:outline-none">
                <svg id="icon-hamburger" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="icon-close" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white hidden" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden bg-white shadow-lg border-t">
            <nav class="flex flex-col p-4">
                <a href="{{ route('umum.index') }}" class="py-2 menu-divider !text-[#000000]">Beranda</a>

                <a href="{{ route('visi-misi') }}" class="py-2 menu-divider !text-[#000000]">Visi & Misi</a>

                <div class="menu-divider">
                    <div class="mobile-menu-item">
                        <span>Profil</span>
                        <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="submenu">
                        <a href="{{ route('tentangPKK') }}">Tentang PKK</a>
                        <a href="{{ route('sejarahSingkat') }}">Sejarah Singkat PKK</a>
                        <a href="{{ route('profilKetuaPengurus') }}">Profil Ketua & Pengurus PKK</a>
                        <a href="{{ route('profilKetuaPembina') }}">Profil Pembina PKK</a>
                        <a href="{{ route('atributMars') }}">Atribut & Mars PKK</a>
                    </div>
                </div>

                <div class="menu-divider">
                    <div class="mobile-menu-item">
                        <span>Pokja PKK</span>
                        <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="submenu">
                        <a href="{{ route(name: 'pokja1') }}">Pokja I</a>
                        <a href="{{ route(name: 'pokja2') }}">Pokja II</a>
                        <a href="{{ route(name: 'pokja3') }}">Pokja III</a>
                        <a href="{{ route(name: 'pokja4') }}">Pokja IV</a>
                    </div>
                </div>

                <div class="menu-divider">
                    <div class="mobile-menu-item">
                        <span>Sekretariat</span>
                        <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="submenu">
                        <a href="">Sekretariat</a>
                        <a href="">Poksus</a>
                    </div>
                </div>

                <div class="menu-divider">
                    <div class="mobile-menu-item">
                        <span>Informasi</span>
                        <svg class="h-4 w-4 arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <div class="submenu">
                        <a href="">Berita</a>
                        <a href="">Pengumuman</a>
                        <a href="">Agenda</a>
                    </div>
                </div>

                <a href="" class="py-2 menu-divider !text-[#000000]">Unduh</a>

                <a href="" class="py-2 !text-[#000000]">Kontak</a>
            </nav>
        </div>
    </div>

    <!-- <div class="color-strip">
        <div class="strip-red"></div>
        <div class="strip-yellow"></div>
        <div class="strip-green"></div>
    </div> -->
</header>

<script>
const navbar = document.getElementById('navbar');
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
const iconHamburger = document.getElementById('icon-hamburger');
const iconClose = document.getElementById('icon-close');

hamburger.addEventListener('click', () => {
    mobileMenu.classList.toggle('show');
    iconHamburger.classList.toggle('hidden');
    iconClose.classList.toggle('hidden');
});

const menuItems = document.querySelectorAll('.mobile-menu-item');
menuItems.forEach(item => {
    item.addEventListener('click', () => {
        const submenu = item.nextElementSibling;
        const arrow = item.querySelector('.arrow');

        document.querySelectorAll('.submenu').forEach(sm => {
            if (sm !== submenu) sm.style.display = 'none';
        });
        document.querySelectorAll('.arrow').forEach(a => {
            if (a !== arrow) a.classList.remove('open');
        });

        if (submenu.style.display === 'flex') {
            submenu.style.display = 'none';
            arrow.classList.remove('open');
        } else {
            submenu.style.display = 'flex';
            arrow.classList.add('open');
        }
    });
});

window.addEventListener('scroll', () => {
    if (window.scrollY > 10) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});
</script>

<script>
function updateJam() {
    const hari = ["MINGGU", "SENIN", "SELASA", "RABU", "KAMIS", "JUMAT", "SABTU"];
    const bulan = ["JANUARI", "FEBRUARI", "MARET", "APRIL", "MEI", "JUNI", "JULI", "AGUSTUS", "SEPTEMBER", "OKTOBER",
        "NOVEMBER", "DESEMBER"
    ];
    const now = new Date();

    document.getElementById("tanggalJam").innerText =
        `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}, ${now.toLocaleTimeString()}`;
}

updateJam();
setInterval(updateJam, 1000);
</script>