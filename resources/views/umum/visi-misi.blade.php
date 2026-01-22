@extends('layouts.umum')
@section('title', 'Visi & Misi PKK')

<style>
    .ck-content ul {
        list-style-type: disc;
        padding-left: 1.5rem;
    }

    .ck-content ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
    }

    .ck-content p {
        margin-bottom: 0.75rem;
    }

    .ck-content h1,
    .ck-content h2,
    .ck-content h3 {
        font-weight: 700;
        margin-bottom: 0.75rem;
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
</style>

@section('content')

    <!-- ===== HERO / SAMPUL ===== -->
    <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
        <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-black/55"></div>

        <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white scroll-animate">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
                VISI & MISI PKK
            </h1>

            <p class="max-w-2xl text-base md:text-lg leading-relaxed scroll-animate">
                Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis
                pemerintah dalam mewujudkan keluarga yang sejahtera, mandiri,
                dan berkualitas.
            </p>

            <!-- ===== BREADCRUMB ===== -->
            <nav class="mt-6" aria-label="Breadcrumb">
                <ol class="flex flex-wrap items-center text-sm md:text-base text-gray-200 gap-2">

                    <li>
                        <a href="{{ route('umum.index') }}"
                            class="!text-[#38bdf8] hover:!text-white transition font-medium">
                            Beranda
                        </a>

                    </li>

                    <li class="opacity-60">›</li>

                    <li class="font-semibold text-white">
                        Visi & Misi
                    </li>

                </ol>
            </nav>
        </div>
    </div>

    <!-- ===== KONTEN ===== -->
    <div class="container mx-auto px-4 md:px-12 lg:px-24 py-16 scroll-animate">
        <div class="grid grid-cols-1 gap-12">

            <!-- CARD VISI MISI -->
            <div class="bg-white rounded-md shadow-xl hover:shadow-2xl transition
                            p-8 md:p-12 lg:p-16 min-h-[400px] scroll-animate">

                @if($visimisi)
                    <div class="ck-content text-gray-700 leading-relaxed text-lg md:text-xl">
                        {!! $visimisi->description !!}
                    </div>
                @else
                    <p class="text-gray-500 italic text-center text-lg">
                        Visi & Misi belum tersedia.
                    </p>
                @endif

            </div>

        </div>
    </div>

    {{-- Script Scroll Animation --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        observer.unobserve(entry.target); // sekali muncul
                    }
                });
            }, { threshold: 0.2 }); // 20% elemen terlihat

            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
@endsection