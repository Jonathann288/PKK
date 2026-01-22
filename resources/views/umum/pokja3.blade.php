@extends('layouts.umum')
@section('title', 'POKJA III')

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

    /* Animasi fade in + slide up */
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

    .judul-pokja {
        position: relative;
        display: inline-block;
        padding-bottom: 10px;
    }

    .judul-pokja::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 80px;
        /* panjang garis */
        height: 4px;
        /* tebal garis */
        background-color: #38bdf8;
        /* hijau */
        border-radius: 2px;
    }
</style>

@section('content')
    <div>

        {{-- Header / Hero --}}
        <div class="relative w-full h-[280px] md:h-[360px] overflow-hidden scroll-animate">
            <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/55"></div>

            <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
                <h1 class="text-3xl md:text-5xl font-extrabold mb-4 scroll-animate">
                    POKJA III
                </h1>
                <p class="max-w-2xl text-base md:text-lg leading-relaxed scroll-animate">
                    Pemberdayaan dan Kesejahteraan Keluarga sebagai mitra strategis
                    pemerintah dalam mewujudkan keluarga yang sejahtera, mandiri,
                    dan berkualitas.
                </p>

                <nav class="mt-6 scroll-animate" aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center text-sm md:text-base text-gray-200 gap-2">
                        <li>
                            <a href="{{ route('umum.index') }}"
                                class="!text-[#38bdf8] hover:!text-white transition font-medium">
                                Beranda
                            </a>
                        </li>
                        <li class="opacity-60">›</li>
                        <li class="font-semibold text-white">POKJA PKK</li>
                        <li class="opacity-60">›</li>
                        <li class="font-semibold text-white">POKJA III</li>
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Konten Utama --}}
        {{-- Konten Utama --}}
        <div class="container mx-auto px-4 md:px-12 lg:px-20 py-12">

            {{-- CARD ANGGOTA --}}
            <div class="bg-white shadow-lg rounded-sm p-6 md:p-10 mb-12 scroll-animate">

                {{-- Judul Bidang --}}
                <h2 class="judul-pokja text-left text-xl md:text-2xl font-extrabold mb-10">
                    SUSUNAN ANGGOTA POKJA III
                </h2>

                <div class="flex flex-col items-center gap-10">

                    {{-- Ketua Bidang --}}
                    @php $ketuaBidang = $anggota->where('jabatan', 'Ketua Bidang')->first(); @endphp
                    @if($ketuaBidang)
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $ketuaBidang->foto) }}"
                                class="w-48 h-56 object-cover rounded-lg mx-auto mb-3">
                            <p class="text-sm font-semibold">{{ $ketuaBidang->nama }}</p>
                            <p class="text-xs text-gray-500">{{ $ketuaBidang->jabatan }}</p>
                        </div>
                    @else
                        <div class="text-center text-gray-500">
                            Data POKJA I belum tersedia.
                        </div>
                    @endif

                    {{-- Ketua & Wakil --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-10 scroll-animate">
                        @foreach($anggota->whereIn('jabatan', ['Ketua Pokja III', 'Wakil Ketua Pokja III']) as $item)
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                    class="w-40 h-48 object-cover rounded-sm mx-auto mb-2">
                                <p class="text-sm font-medium">{{ $item->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $item->jabatan }}</p>
                            </div>
                        @endforeach
                    </div>

                    {{-- Sekretaris & Anggota --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mt-4 scroll-animate">
                        @foreach($anggota->whereIn('jabatan', ['Sekretaris', 'Anggota']) as $item)
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                    class="w-36 h-44 object-cover rounded-sm mx-auto mb-2">
                                <p class="text-sm font-medium">{{ $item->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $item->jabatan }}</p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

            {{-- CARD DESKRIPSI --}}
            <div class="bg-white shadow-lg rounded-md p-6 md:p-10 scroll-animate">

                <h2 class="judul-pokja text-left text-xl md:text-2xl font-extrabold mb-8">
                    TENTANG POKJA III
                </h2>

                @if($kontenpokja3)
                    <div class="prose prose-lg max-w-none text-gray-700 ck-content">
                        {!! $kontenpokja3->description !!}
                    </div>
                @else
                    <div class="text-center text-gray-500">
                        Data POKJA II belum tersedia.
                    </div>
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
            }, {
                threshold: 0.2
            }); // 20% elemen terlihat

            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
@endsection