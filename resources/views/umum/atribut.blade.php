@extends('layouts.umum')
@section('title', 'Atribut & Mars PKK')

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

@keyframes pulseLogo {
    0% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.08);
        opacity: 0.85;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.animate-pulse-logo {
    animation: pulseLogo 2.2s ease-in-out infinite;
}
</style>

@section('content')

<!-- Sampul Spanduk -->
<div class="relative w-full h-[280px] md:h-[360px] overflow-hidden">
    <img src="{{ asset('images/sampul2.jpg') }}" class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-black/55"></div>

    <div class="relative z-10 h-full flex flex-col justify-center px-6 md:px-16 text-white">
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">
            ATRIBUT & MARS PKK
        </h1>
        <p class="max-w-2xl text-base md:text-lg leading-relaxed">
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
                <li class="font-semibold text-white">Profil</li>
                <li class="opacity-60">›</li>
                <li class="font-semibold text-white">Atribut & Mars PKK</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Konten Card -->
<div class="container mx-auto px-3 md:px-12 lg:px-20 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <div class="bg-white shadow-lg p-6 hover:shadow-2xl transition md:col-span-2 rounded-md">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">

                <!-- TEKS -->
                <div class="md:col-span-2">
                    <div class="ck-content text-gray-600 leading-relaxed">
                        {!! $atributMars ? $atributMars->description : 'Atribut & Mars PKK belum tersedia.' !!}
                    </div>
                </div>

                <!-- AUDIO PLAYER -->
                <div class="flex flex-col items-center justify-center bg-white rounded-xl p-6 shadow-inner">
                    <img src="{{ asset('images/logoPKK2.png') }}" class="w-28 h-28 mb-4 animate-pulse-logo"
                        alt="Logo PKK">


                    <h3 class="font-bold text-lg mb-3 text-gray-700">
                        Mars PKK
                    </h3>

                    <audio controls controlsList="nodownload" oncontextmenu="return false" class="w-full">
                        <source src="{{ asset('audio/mars-pkk.mp3') }}" type="audio/mpeg">
                        Browser Anda tidak mendukung audio.
                    </audio>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

<style>
@keyframes spinSlow {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}

.animate-spin-slow {
    animation: spinSlow 12s linear infinite;
}
</style>