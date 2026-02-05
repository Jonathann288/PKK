@extends('layouts.umum')
@section('title', 'Pemberdayaan & Kesejahteraan Keluarga Provinsi Papua Selatan')

<style>
    .ckeditor-content * {
        margin: 0 !important;
        padding: 0 !important;
        text-align: justify !important;
        max-width: 100% !important;
        word-wrap: break-word;
        box-sizing: border-box;
    }

    .ckeditor-content p,
    .ckeditor-content div {
        margin-bottom: 1rem !important;
    }

    .ckeditor-content img {
        max-width: 100% !important;
        height: auto !important;
    }
</style>

<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    #beritaSlider {
        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;
    }

    #beritaSlider.dragging {
        scroll-behavior: auto;
    }
</style>


{{-- HERO --}}
@section('hero')
    <section id="hero" class="relative overflow-hidden min-h-screen bg-center bg-no-repeat bg-fixed" style="
            padding-top: 0;
            background-image: url('{{ ($hero && $hero->image)
        ? asset('storage/' . $hero->image)
        : asset('images/heroPKK2.jpg') }}');
            background-size: cover;
            background-position: center;
        ">

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-gray-800/60"></div>

        {{-- Decorative blur --}}
        <div class="absolute -top-20 -right-20 w-96 h-96 bg-gray-600 rounded-full blur-3xl opacity-30"></div>
        <div class="absolute bottom-0 -left-20 w-96 h-96 bg-gray-600 rounded-full blur-3xl opacity-30"></div>

        {{-- CONTENT HERO --}}
        <div class="relative z-10 flex items-center justify-center min-h-screen px-6">
            <div class="text-center text-white max-w-4xl">

                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6 scroll-animate">
                    {!! $hero->title ?? ''!!}
                </h1>

                <p class="text-base md:text-lg text-gray-200 leading-relaxed scroll-animate">
                    PKK sebagai mitra strategis pemerintah dalam mewujudkan keluarga
                    yang sejahtera, mandiri, berdaya saing, dan berkualitas di seluruh
                    lapisan masyarakat.
                </p>

            </div>
        </div>

        {{-- Scroll Down --}}
        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-20">
            <button id="scrollDownBtn" class="animate-bounce">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-white hover:text-[#36a9dd]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

    </section>
@endsection


{{-- CONTENT --}}
@section('content')
    <section id="sambutan" class="relative z-10 -mt-20 pb-16">

        {{-- Background --}}
       <div class="absolute inset-0 -z-10 bg-white/70 backdrop-blur-sm">
            <img src="{{ asset('images/heroPKK.png') }}" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-white/80 -z-10 backdrop-blur-sm"></div>

        <div class="container mx-auto px-6 md:px-12 lg:px-20">

            {{-- 🔥 FLEX MOBILE → GRID DESKTOP --}}
            <div class="flex flex-col md:grid md:grid-cols-2 items-center gap-12 md:gap-16">

                {{-- FOTO --}}
                <div class="flex justify-center order-1 opacity-0 -translate-x-10 transition duration-700 ease-out"
                    data-animate>

                    <div class="w-full md:w-[80%] lg:w-[60%] text-center md:text-left">
                        <img src="{{ $sambutan && $sambutan->foto
        ? asset('storage/' . $sambutan->foto)
        : asset('img/default-user.png') }}" alt="{{ $sambutan->nama ?? 'Sambutan' }}"
                            class="w-full h-auto object-contain rounded-md">

                        <div class="mt-4">
                            <p class="text-md font-bold text-gray-900">
                                {{ $sambutan->nama ?? '' }}
                            </p>
                            <p class="text-gray-700 italic">
                                {{ $sambutan->gelar ?? ''}}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="order-2 opacity-0 md:translate-x-10 transition duration-700 ease-out" data-animate>

                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-gray-900">
                        Kata Sambutan
                        <span class="block w-20 h-1 bg-[#36a9dd] mt-2 rounded"></span>
                    </h2>
                    <div class="text-lg leading-relaxed text-gray-700 mb-4 max-w-xl ckeditor-content">
                        {{ \Illuminate\Support\Str::limit(strip_tags($sambutan->isi ?? ''), 280, '...') }}
                    </div>
                    <a href="{{ route('sambutan.detail') }}"
                        class="inline-flex items-center gap-2 text-[#36a9dd] hover:text-blue-600 font-semibold transition">
                        Baca Selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

            </div>
        </div>
        @if($sambutan)
            {{-- tampilkan sambutan --}}
        @else
            <div class="text-center text-gray-500">
                Kata sambutan belum tersedia
            </div>
        @endif
    </section>

    {{-- POKJA --}}
    <div class="container mx-auto px-6 md:px-12 lg:px-20 mt-20">

        <div class="text-center mb-12">
            <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                KELOMPOK KERJA PKK
            </h3>
            <span class="block w-24 h-1 bg-[#36a9dd] mx-auto mt-3 rounded"></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            {{-- POKJA I --}}
            <a href="{{ route('pokja1') }}" class="block bg-white/90 backdrop-blur-md rounded-2xl p-6 shadow-md
                                          hover:shadow-xl hover:-translate-y-1 transition
                                          text-center cursor-pointer group">

                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full
                                                bg-[#36a9dd]/20 text-[#36a9dd] text-2xl font-bold
                                                group-hover:scale-105 transition">
                    I
                </div>

                <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-[#36a9dd] transition">
                    Pokja I
                </h4>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Deskripsi singkat kelompok kerja PKK Pokja I.
                </p>
            </a>

            {{-- POKJA II --}}
            <a href="{{ route('pokja2') }}" class="block bg-white/90 backdrop-blur-md rounded-2xl p-6 shadow-md
                                          hover:shadow-xl hover:-translate-y-1 transition
                                          text-center cursor-pointer group">

                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full
                                                bg-[#36a9dd]/20 text-[#36a9dd] text-2xl font-bold
                                                group-hover:scale-105 transition">
                    II
                </div>

                <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-[#36a9dd] transition">
                    Pokja II
                </h4>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Deskripsi singkat kelompok kerja PKK Pokja II.
                </p>
            </a>

            {{-- POKJA III --}}
            <a href="{{ route('pokja3') }}" class="block bg-white/90 backdrop-blur-md rounded-2xl p-6 shadow-md
                                          hover:shadow-xl hover:-translate-y-1 transition
                                          text-center cursor-pointer group">

                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full
                                                bg-[#36a9dd]/20 text-[#36a9dd] text-2xl font-bold
                                                group-hover:scale-105 transition">
                    III
                </div>

                <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-[#36a9dd] transition">
                    Pokja III
                </h4>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Deskripsi singkat kelompok kerja PKK Pokja III.
                </p>
            </a>

            {{-- POKJA IV --}}
            <a href="{{ route('pokja4') }}" class="block bg-white/90 backdrop-blur-md rounded-2xl p-6 shadow-md
                                          hover:shadow-xl hover:-translate-y-1 transition
                                          text-center cursor-pointer group">

                <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full
                                                bg-[#36a9dd]/20 text-[#36a9dd] text-2xl font-bold
                                                group-hover:scale-105 transition">
                    IV
                </div>

                <h4 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-[#36a9dd] transition">
                    Pokja IV
                </h4>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Deskripsi singkat kelompok kerja PKK Pokja IV.
                </p>
            </a>

        </div>
    </div>

    {{-- 🔥 SLIDER BERITA TERBARU (SWIPE) --}}
    <section class="container mx-auto px-6 md:px-12 lg:px-20 mt-24">

        <div class="text-center mb-10">
            <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">
                BERITA TERBARU
            </h3>
            <span class="block w-24 h-1 bg-[#36a9dd] mx-auto mt-3 rounded"></span>
        </div>

        <div class="overflow-x-auto no-scrollbar scroll-smooth" id="beritaSlider" style="scroll-snap-type: x mandatory;">

            <div class="flex gap-6">

                @if($berita->count())
                    @foreach($berita->chunk(5) as $chunk)
                        <div class="min-w-full flex gap-6 scroll-snap-align-start">

                            @foreach($chunk as $item)
                                <a href="{{ route('berita.show', $item->id) }}"
                                    class="min-w-full sm:min-w-[48%] lg:min-w-[18%]
                                                                                                                          bg-white/90 backdrop-blur-md rounded-sm
                                                                                                                          overflow-hidden shadow-md hover:shadow-xl
                                                                                                                          transition block">

                                    {{-- THUMBNAIL --}}
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="w-full h-40 object-cover">

                                    <div class="p-4">
                                        <h4 class="font-bold text-gray-900 text-sm line-clamp-2">
                                            {{ $item->title }}
                                        </h4>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $item->created_at->translatedFormat('d F Y') }}
                                        </p>

                                        <span class="inline-block mt-3 text-[#36a9dd] text-sm font-semibold">
                                            Baca →
                                        </span>
                                    </div>
                                </a>
                            @endforeach

                        </div>
                    @endforeach
                @else
                    <div class="text-center text-gray-500 py-10">
                        Belum ada berita tersedia
                    </div>
                @endif


            </div>
        </div>
    </section>


@endsection

{{-- SCRIPT --}}
@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const elements = document.querySelectorAll('[data-animate]');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('opacity-0', '-translate-x-10',
                            'md:translate-x-10');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });

            elements.forEach(el => observer.observe(el));

            document.getElementById('scrollDownBtn')
                .addEventListener('click', () => {
                    document.getElementById('sambutan')
                        .scrollIntoView({
                            behavior: 'smooth'
                        });
                });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const slider = document.getElementById("beritaSlider");

            let isDown = false;
            let startX;
            let scrollLeft;
            let velocity = 0;
            let lastX;
            let lastTime;
            let momentumID;

            const slideWidth = slider.querySelector('.min-w-full')?.offsetWidth || slider.offsetWidth;

            slider.addEventListener("mousedown", (e) => {
                isDown = true;
                slider.classList.add("dragging");
                startX = e.pageX;
                lastX = startX;
                scrollLeft = slider.scrollLeft;
                lastTime = Date.now();
                cancelAnimationFrame(momentumID);
            });

            slider.addEventListener("mouseup", () => {
                isDown = false;
                slider.classList.remove("dragging");
                applyMomentum();
            });

            slider.addEventListener("mouseleave", () => {
                if (!isDown) return;
                isDown = false;
                slider.classList.remove("dragging");
                applyMomentum();
            });

            slider.addEventListener("mousemove", (e) => {
                if (!isDown) return;
                e.preventDefault();

                const x = e.pageX;
                const dx = x - lastX;
                const now = Date.now();
                const dt = now - lastTime;

                velocity = dx / dt;
                slider.scrollLeft -= dx;

                lastX = x;
                lastTime = now;
            });

            function applyMomentum() {
                let currentVelocity = velocity * 40;

                function momentum() {
                    slider.scrollLeft -= currentVelocity;
                    currentVelocity *= 0.92;

                    if (Math.abs(currentVelocity) > 0.5) {
                        momentumID = requestAnimationFrame(momentum);
                    } else {
                        snapToSlide();
                    }
                }

                momentum();
            }

            function snapToSlide() {
                const slideWidth = slider.offsetWidth;
                const index = Math.round(slider.scrollLeft / slideWidth);

                slider.scrollTo({
                    left: index * slideWidth,
                    behavior: "smooth"
                });
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const slider = document.getElementById("beritaSlider");
            if (!slider) return;

            let autoScrollInterval;
            let isHover = false;
            let isUserInteracting = false;

            const scrollSpeed = 0.8;   // kecepatan scroll
            const delayStart = 2000;   // delay awal
            const resetDelay = 1200;   // delay sebelum balik ke awal

            function startAutoScroll() {
                stopAutoScroll();

                autoScrollInterval = setInterval(() => {
                    if (isHover || isUserInteracting) return;

                    slider.scrollLeft += scrollSpeed;

                    // 🔁 JIKA SUDAH MENTOK KANAN
                    if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 5) {
                        stopAutoScroll();

                        // animasi balik ke awal
                        setTimeout(() => {
                            slider.scrollTo({
                                left: 0,
                                behavior: "smooth"
                            });

                            // lanjut auto scroll lagi
                            setTimeout(startAutoScroll, 800);
                        }, resetDelay);
                    }

                }, 20);
            }

            function stopAutoScroll() {
                if (autoScrollInterval) clearInterval(autoScrollInterval);
            }

            // Hover pause
            slider.addEventListener("mouseenter", () => {
                isHover = true;
            });

            slider.addEventListener("mouseleave", () => {
                isHover = false;
            });

            // User interaction pause
            slider.addEventListener("mousedown", () => {
                isUserInteracting = true;
                stopAutoScroll();
            });

            slider.addEventListener("mouseup", () => {
                isUserInteracting = false;
                setTimeout(startAutoScroll, 1500);
            });

            slider.addEventListener("touchstart", () => {
                isUserInteracting = true;
                stopAutoScroll();
            });

            slider.addEventListener("touchend", () => {
                isUserInteracting = false;
                setTimeout(startAutoScroll, 1500);
            });

            // start awal
            setTimeout(startAutoScroll, delayStart);
        });
    </script>
@endsection