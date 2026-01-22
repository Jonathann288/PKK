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
<section id="hero"
    class="relative overflow-hidden min-h-screen bg-center bg-no-repeat bg-fixed"
    style="
        padding-top: 0;
        background-image: url('{{ asset('images/heroPKK2.jpg') }}');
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
                PEMBERDAYAAN & KESEJAHTERAAN KELUARGA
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
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-10 h-10 text-white hover:text-[#36a9dd]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
    <div class="absolute inset-0 -z-10">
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
                    <img src="{{ asset('images/fotoPemimpin.png') }}" alt="Ketua PKK"
                        class="w-full h-auto object-contain">

                    <div class="mt-4">
                        <p class="text-md font-bold text-gray-900">
                            Ketua Pemberdayaan & Kesejahteraan Keluarga
                        </p>
                        <p class="text-gray-700 italic">
                            Gelar. Nama Ketua, Gelar
                        </p>
                    </div>
                </div>
            </div>

            {{-- TEKS --}}
            <div class="order-2 opacity-0 md:translate-x-10 transition duration-700 ease-out" data-animate>

                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 text-gray-900">
                    Kata Sambutan
                    <span class="block w-20 h-1 bg-[#36a9dd] mt-2 rounded"></span>
                </h2>

                <p class="text-lg leading-relaxed text-gray-700 mb-4 max-w-xl">
                    Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa karena atas
                    rahmat-Nya kita dapat terus menjalankan pembangunan secara berkelanjutan.
                    Melalui website ini kami berharap masyarakat memperoleh informasi yang
                    transparan dan mudah diakses.
                </p>

                <a href="#" class="text-[#36a9dd] hover:underline font-medium">
                    Lihat Selengkapnya →
                </a>
            </div>

        </div>
    </div>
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

        @foreach(['I', 'II', 'III', 'IV'] as $pokja)
        <div class="bg-white/90 backdrop-blur-md rounded-2xl p-6 shadow-md hover:shadow-xl transition text-center">
            <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center rounded-full
                                bg-[#36a9dd]/20 text-[#36a9dd] text-2xl font-bold">
                {{ $pokja }}
            </div>
            <h4 class="text-xl font-bold text-gray-900 mb-2">
                Pokja {{ $pokja }}
            </h4>
            <p class="text-gray-600 text-sm leading-relaxed">
                Deskripsi singkat kelompok kerja PKK.
            </p>
        </div>
        @endforeach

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

            @php
            $beritaDummy = collect([
            ['judul' => 'Kegiatan PKK Tingkat Provinsi', 'tgl' => '12 Januari 2026', 'img' => 'berita1.jpg'],
            ['judul' => 'Rapat Koordinasi Pengurus PKK', 'tgl' => '13 Januari 2026', 'img' => 'berita2.jpg'],
            ['judul' => 'Pelatihan UMKM Binaan PKK', 'tgl' => '14 Januari 2026', 'img' => 'berita3.jpg'],
            ['judul' => 'Sosialisasi Program Pokja', 'tgl' => '15 Januari 2026', 'img' => 'berita4.jpg'],
            ['judul' => 'Bakti Sosial PKK Papua Selatan', 'tgl' => '16 Januari 2026', 'img' => 'berita5.jpg'],
            ['judul' => 'Kunjungan Kerja Ketua PKK', 'tgl' => '17 Januari 2026', 'img' => 'berita6.jpg'],
            ['judul' => 'Lomba Kreativitas Kader PKK', 'tgl' => '18 Januari 2026', 'img' => 'berita7.jpg'],
            ['judul' => 'Pembinaan Keluarga Sejahtera', 'tgl' => '19 Januari 2026', 'img' => 'berita8.jpg'],
            ['judul' => 'Monitoring Program PKK', 'tgl' => '20 Januari 2026', 'img' => 'berita9.jpg'],
            ['judul' => 'Evaluasi Kinerja Tahunan PKK', 'tgl' => '21 Januari 2026', 'img' => 'berita10.jpg'],
            ]);
            @endphp

            @foreach($beritaDummy->chunk(5) as $chunk)
            <div class="min-w-full flex gap-6 scroll-snap-align-start">

                @foreach($chunk as $item)
                <div class="min-w-full sm:min-w-[48%] lg:min-w-[18%]
                               bg-white/90 backdrop-blur-md rounded-sm
                               overflow-hidden shadow-md hover:shadow-xl transition">

                    <img src="{{ asset('images/' . $item['img']) }}" class="w-full h-40 object-cover">

                    <div class="p-4">
                        <h4 class="font-bold text-gray-900 text-sm line-clamp-2">
                            {{ $item['judul'] }}
                        </h4>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $item['tgl'] }}
                        </p>
                        <span class="inline-block mt-3 text-[#36a9dd] text-sm font-semibold">
                            Baca →
                        </span>
                    </div>
                </div>
                @endforeach

            </div>
            @endforeach


        </div>
    </div>
</section>


@endsection

{{-- SCRIPT --}}
@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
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
document.addEventListener("DOMContentLoaded", function() {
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
@endsection