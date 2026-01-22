<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/logoPKK2.png') }}" type="image/png">
    <title>@yield('title', 'Pemberdayaan Kesejahteraan Keluarga')</title>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Meta SEO -->
    <meta name="description" content="Pemberdayaan Kesejahteraan Keluarga Provinsi Papua Selatan.">
    <meta name="keywords" content="PKK Papua Selatan, Pemberdayaan, Kesejahteraan, Keluarga">
    <meta name="author" content="PKK Papua Selatan">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* === LOADING OPENING (WELCOME SCREEN) === */
        #loading-opening {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.8s ease;
        }

        #loading-opening img {
            width: 300px;
            animation: zoomIn 1s ease-in-out;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.7);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* === LOADING PAGE (PINDAH HALAMAN) === */
        #loading-page {
            position: fixed;
            inset: 0;
            background: white;
            z-index: 9998;
            display: none;
            justify-content: center;
            align-items: center;
        }

        /* === DOT LOADER === */
        .dot-loader {
            display: flex;
            gap: 14px;
        }

        .dot-loader span {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #1F7A3E;
            animation: dotBounce 1.4s infinite ease-in-out;
        }

        .dot-loader span:nth-child(2) {
            background: #4CAF6A;
            animation-delay: 0.2s;
        }

        .dot-loader span:nth-child(3) {
            background: #C9A227;
            animation-delay: 0.4s;
        }

        .dot-loader span:nth-child(4) {
            background: #5fcfdb;
            animation-delay: 0.6s;
        }

        .dot-loader span:nth-child(5) {
            background: #63e1f5;
            animation-delay: 0.6s;
        }

        @keyframes dotBounce {

            0%,
            80%,
            100% {
                transform: translateY(0);
                opacity: 0.4;
            }

            40% {
                transform: translateY(-12px);
                opacity: 1;
            }
        }

        /* === NAVBAR === */
        .navbar-fixed {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .2);
        }

        main {
            padding-top: 5rem;
        }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* === Animasi fade in + slide up === */
        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Kelas default elemen sebelum muncul */
        .scroll-animate {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        /* Kelas aktif saat muncul */
        .scroll-animate.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Turunkan konten sedikit agar tidak mepet navbar */
        main {
            padding-top: calc(7rem + 1rem);
        }

        /* Mobile sedikit lebih besar */
        @media (max-width: 768px) {
            main {
                padding-top: calc(7rem + 1rem);
            }
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900">

    <!-- WELCOME SCREEN -->
    <div id="loading-opening">
        <img src="{{ asset('images/logoPKK2.png') }}" alt="Logo PKK">
    </div>

    <!-- LOADING PINDAH HALAMAN -->
    <div id="loading-page">
        <div class="dot-loader">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <!-- CONTENT -->
    <div id="content" style="display:none;">
        <div class="navbar-fixed">
            @include('partials.navbar')
        </div>

        @yield('hero')

        <main class="pt-20 min-h-screen flex flex-col">

            <div class="w-full px-0 pt-0 pb-10 flex-grow scroll-animate">
                @yield('content')
            </div>

            <footer class="bg-gray-800 text-white mt-20 mt-auto">
                <div class="container mx-auto px-6 py-12">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        {{-- Logo dan Kontak --}}
                        <div>
                            <div class="flex items-start gap-3 mb-4">
                                <img src="{{ asset('images/logoPKK2.png') }}" alt="Logo" class="w-24 h-20">
                                <div>
                                    <h3 class="font-bold text-lg">Pemberdayaan & Kesejahteraan Keluarga</h3>
                                    <p class="text-sm">PROVINSI PAPUA SELATAN</p>
                                </div>
                            </div>

                            <p class="text-sm mb-4">
                                Jl. Yobar 1 No.3, Rimba Jaya, Kec. Merauke, Kabupaten Merauke, Papua 99615
                            </p>
                            <p class="text-sm mb-2"><span class="font-semibold">Kontak:</span> 0812-7832-3511</p>
                            <p class="hover:underline cursor-pointer text-sm"
                                onclick="window.open('mailto:example@example.id')">
                                <span class="font-semibold">Email:</span> example@example.id
                            </p>
                        </div>

                        {{-- Quick Links --}}
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Menu</h3>
                            <ul class="space-y-2 text-sm">
                                <li><a href="{{ url('/') }}" class="hover:text-blue-300">Beranda</a></li>
                                <li><a href="{{ url('tentangPKK') }}" class="hover:text-blue-300">Tentang Kami</a></li>
                                <li><a href="{{ url('visi-misi') }}" class="hover:text-blue-300">Visi & Misi</a></li>
                                <li><a href="{{ url('/berita') }}" class="hover:text-blue-300">Berita</a></li>
                                <li><a href="{{ url('/galeri') }}" class="hover:text-blue-300">Galeri</a></li>
                                <li><a href="{{ url('/kontak') }}" class="hover:text-blue-300">Kontak</a></li>
                            </ul>
                        </div>

                        {{-- Jam Pelayanan --}}
                        <div>
                            <h3 class="font-semibold text-lg mb-4">Jam Pelayanan</h3>
                            <p class="text-sm mb-4">Jam Pelayanan Pemberdayaan & Kesejahteraan Keluarga (PKK) Papua
                                Selatan:</p>
                            <ul class="space-y-2 text-sm">
                                <li><span class="font-bold">Senin - Kamis:</span> 07.30 - 16.00 WIT</li>
                                <li><span class="font-bold">Jumat:</span> 07.30 - 16.30 WIT</li>
                                <li><span class="font-bold">Sabtu - Minggu:</span> LIBUR</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Garis pemisah --}}
                    <div class="border-t border-gray-700 mt-8 pt-6">
                        <div class="flex flex-col md:flex-row justify-between items-center">
                            {{-- Copyright --}}
                            <div class="text-sm mb-4 md:mb-0">
                                © 2025 <span class="font-bold">Pemberdayaan & Kesejahteraan Keluarga (PKK) Provinsi
                                    Papua Selatan</span>. All Rights
                                Reserved.
                            </div>

                            {{-- Links tambahan --}}
                            <div class="flex flex-wrap justify-center gap-4 text-sm">
                                <div class="flex space-x-4 mb-4">
                                    <a href="#"
                                        class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-blue-600 transition">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-blue-400 transition">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-pink-600 transition">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <a href="#"
                                        class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-red-600 transition">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const opening = document.getElementById("loading-opening");
            const pageLoader = document.getElementById("loading-page");
            const content = document.getElementById("content");

            const isHome = location.pathname === "/" || location.pathname === "/home";

            if (isHome) localStorage.removeItem("sudahOpening");
            const sudahOpening = localStorage.getItem("sudahOpening");

            if (!sudahOpening && isHome) {
                window.addEventListener("load", () => {
                    setTimeout(() => {
                        opening.style.opacity = "0";
                        setTimeout(() => {
                            opening.style.display = "none";
                            content.style.display = "block";
                        }, 800);
                    }, 2200);
                });
                localStorage.setItem("sudahOpening", "true");
            } else {
                opening.style.display = "none";
                content.style.display = "block";
            }

            /* LOADING PINDAH HALAMAN */
            document.querySelectorAll("a").forEach(link => {
                link.addEventListener("click", function (e) {
                    const href = this.getAttribute("href");
                    if (
                        href &&
                        !href.startsWith("#") &&
                        !href.startsWith("javascript") &&
                        !this.hasAttribute("download")
                    ) {
                        e.preventDefault();
                        pageLoader.style.display = "flex";
                        setTimeout(() => window.location.href = href, 300);
                    }
                });
            });
        });

        /* FIX BACK BUTTON */
        window.addEventListener("pageshow", e => {
            if (e.persisted) {
                document.getElementById("loading-page").style.display = "none";
                document.getElementById("loading-opening").style.display = "none";
                document.getElementById("content").style.display = "block";
            }
        });

        /* Animasi Scroll-triggered */
        document.addEventListener("DOMContentLoaded", function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target); // sekali muncul
                    }
                });
            }, {
                threshold: 0.2
            }); // 20% elemen terlihat

            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>

    @yield('scripts')
</body>

</html>